<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\SellerBankAccount;
use App\Models\SellerProfile;
use App\Models\Transaction;
use App\Models\User;
use App\Services\PayoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutPricingTest extends TestCase
{
    use RefreshDatabase;

    private function makeSeller(string $province = 'Sumatera Utara', string $city = 'Medan'): SellerProfile
    {
        $user = User::create([
            'name' => 'Penjual', 'email' => 'seller' . uniqid() . '@test.com',
            'password' => 'password123', 'role' => 'seller',
        ]);

        return SellerProfile::create([
            'user_id' => $user->id, 'store_name' => 'Toko Uji', 'store_slug' => 'toko-' . uniqid(),
            'city' => $city, 'province' => $province, 'is_store_active' => true,
        ]);
    }

    private function makeBuyerWithCart(SellerProfile $seller, int $price, int $weightGram, int $qty): array
    {
        $buyer = User::create([
            'name' => 'Pembeli', 'email' => 'buyer' . uniqid() . '@test.com',
            'password' => 'password123', 'role' => 'buyer',
        ]);
        $cart = Cart::create(['user_id' => $buyer->id]);

        $category = Category::create(['name' => 'Elektronik', 'slug' => 'elektronik-' . uniqid()]);
        $product = Product::create([
            'seller_profile_id' => $seller->id, 'category_id' => $category->id,
            'name' => 'Laptop Bekas', 'slug' => 'laptop-' . uniqid(), 'description' => 'Masih bagus',
            'price' => $price, 'stock' => 10, 'item_condition' => 'good',
            'weight_gram' => $weightGram, 'status' => 'active',
        ]);
        $cart->items()->create(['product_id' => $product->id, 'quantity' => $qty]);

        $address = Address::create([
            'user_id' => $buyer->id, 'label' => 'Rumah', 'recipient_name' => 'Budi',
            'phone' => '081234567890', 'province' => 'DKI Jakarta', 'city' => 'Jakarta Selatan',
            'district' => 'Tebet', 'postal_code' => '12810',
            'full_address' => 'Jl. Contoh No. 1', 'is_default' => true,
        ]);

        return [$buyer->fresh(), $address];
    }

    public function test_checkout_adds_shipping_and_admin_fee_to_total(): void
    {
        config([
            'marketplace.admin_fee' => 2000,
            'marketplace.shipping.base_fee' => 5000,
            'marketplace.shipping.per_kg' => 3000,
        ]);

        $seller = $this->makeSeller();
        // 2 barang x 750 g = 1.500 g -> 2 kg; Medan -> Jakarta = antar pulau (Sumatera -> Jawa)
        [$buyer, $address] = $this->makeBuyerWithCart($seller, 500000, 750, 2);

        $response = $this->actingAs($buyer, 'sanctum')
            ->postJson('/api/buyer/checkout', ['address_id' => $address->id])
            ->assertCreated();

        // ongkir = 5.000 + 2 x 3.000 + 25.000 = 36.000
        // total  = 1.000.000 + 36.000 + 2.000 = 1.038.000
        $tx = Transaction::firstOrFail();
        $this->assertEquals(1000000, $tx->subtotal);
        $this->assertEquals(36000, $tx->shipping_cost);
        $this->assertEquals(2000, $tx->admin_fee);
        $this->assertEquals(1038000, $tx->total_amount);
        $this->assertSame('Budi', $tx->shipping_recipient);
        $this->assertStringContainsString('Jakarta Selatan', $tx->shipping_address);
        $this->assertEquals(1038000, $response->json('total_to_pay'));
    }

    public function test_estimate_matches_checkout_and_saves_nothing(): void
    {
        $seller = $this->makeSeller();
        [$buyer, $address] = $this->makeBuyerWithCart($seller, 100000, 1000, 1);

        $estimate = $this->actingAs($buyer, 'sanctum')
            ->getJson('/api/buyer/checkout/estimate?address_id=' . $address->id)
            ->assertOk();

        $this->assertSame(0, Transaction::count());

        $checkout = $this->postJson('/api/buyer/checkout', ['address_id' => $address->id])->assertCreated();

        $this->assertEquals($estimate->json('grand_total'), $checkout->json('total_to_pay'));
    }

    public function test_cannot_checkout_with_another_users_address(): void
    {
        $seller = $this->makeSeller();
        [$buyer] = $this->makeBuyerWithCart($seller, 100000, 1000, 1);
        [, $otherAddress] = $this->makeBuyerWithCart($seller, 100000, 1000, 1);

        $this->actingAs($buyer, 'sanctum')
            ->postJson('/api/buyer/checkout', ['address_id' => $otherAddress->id])
            ->assertStatus(422);

        $this->assertSame(0, Transaction::count());
    }

    public function test_payout_deducts_commission_only_from_goods_and_passes_shipping_to_seller(): void
    {
        config(['marketplace.commission_percent' => 2]);

        $seller = $this->makeSeller();
        SellerBankAccount::create([
            'seller_profile_id' => $seller->id, 'bank_name' => 'BCA',
            'account_number' => '1234567890', 'account_holder' => 'Penjual', 'is_primary' => true,
        ]);
        [$buyer, $address] = $this->makeBuyerWithCart($seller, 500000, 1000, 1);

        $tx = Transaction::create([
            'invoice_number' => 'INV-TEST-1', 'buyer_id' => $buyer->id,
            'seller_profile_id' => $seller->id, 'subtotal' => 500000,
            'shipping_cost' => 25000, 'admin_fee' => 2000, 'total_amount' => 527000,
            'status' => 'completed', 'ordered_at' => now(), 'expires_at' => now()->addDay(),
        ]);

        $payout = app(PayoutService::class)->createForTransaction($tx);

        // komisi 2% x 500.000 = 10.000 ; uang seller = 500.000 + 25.000 - 10.000 = 515.000
        $this->assertEquals(10000, $payout->fee);
        $this->assertEquals(525000, $payout->amount);
        $this->assertEquals(515000, $payout->net_amount);
    }

    public function test_web_checkout_page_shows_shipping_and_admin_fee(): void
    {
        $this->withoutVite();

        $seller = $this->makeSeller();
        [$buyer, $address] = $this->makeBuyerWithCart($seller, 100000, 1000, 1);
        $buyer->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($buyer)
            ->get('/buyer/checkout?address_id=' . $address->id)
            ->assertOk()
            ->assertSee('Alamat Pengiriman')
            ->assertSee('Ongkir')
            ->assertSee('Biaya admin')
            // 100.000 + (5.000 + 1 x 3.000 + 25.000) + 2.000 = 135.000
            ->assertSee('135.000');
    }

    public function test_web_checkout_can_add_address_and_validates_province(): void
    {
        $seller = $this->makeSeller();
        [$buyer] = $this->makeBuyerWithCart($seller, 100000, 1000, 1);
        $buyer->forceFill(['email_verified_at' => now()])->save();

        $payload = [
            'label' => 'Kantor', 'recipient_name' => 'Sari', 'phone' => '081200000000',
            'province' => 'Provinsi Palsu', 'city' => 'Bandung', 'district' => 'Coblong',
            'postal_code' => '40132', 'full_address' => 'Jl. Dago No. 10',
        ];

        $this->actingAs($buyer)
            ->post('/buyer/checkout/address', $payload)
            ->assertSessionHasErrors('province');

        $payload['province'] = 'Jawa Barat';

        $this->post('/buyer/checkout/address', $payload)->assertRedirect();
        $this->assertDatabaseHas('addresses', ['user_id' => $buyer->id, 'label' => 'Kantor', 'province' => 'Jawa Barat']);
    }
}
