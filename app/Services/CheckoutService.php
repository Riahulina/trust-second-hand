<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Product;
use App\Models\SellerProfile;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(
        private CartService $cartService,
        private ShippingCalculator $shipping,
    ) {
    }

    /**
     * Rincian biaya per toko (subtotal, ongkir, biaya admin, total) untuk alamat tertentu.
     * Tidak menulis apa pun ke database; dipakai untuk halaman checkout dan estimasi API.
     *
     * @param int[]|null $cartItemIds null = semua item keranjang
     * @return array{groups: array<int, array<string,mixed>>, grand_total: float}
     */
    public function quote(User $user, Address $address, ?array $cartItemIds = null): array
    {
        $this->assertAddressOwner($user, $address);

        $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        $items = $this->loadItems($cart, $cartItemIds);

        $products = Product::whereIn('id', $items->pluck('product_id'))
            ->get()
            ->keyBy('id');

        $this->assertItemsAvailable($items, $products);

        return $this->buildQuote($items, $products, $address);
    }

    /**
     * Membuat satu transaksi per penjual dari isi keranjang.
     * Total = subtotal barang + ongkir + biaya admin. Semua angka dihitung di server.
     *
     * @param int[]|null $cartItemIds null = semua item keranjang
     * @return Collection<int, Transaction>
     */
    public function checkout(User $user, Address $address, ?array $cartItemIds = null): Collection
    {
        $this->assertAddressOwner($user, $address);

        $ids = DB::transaction(function () use ($user, $address, $cartItemIds) {
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);
            $items = $this->loadItems($cart, $cartItemIds);

            // Kunci baris produk agar pengecekan stok aman.
            $products = Product::whereIn('id', $items->pluck('product_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $this->assertItemsAvailable($items, $products);

            $quote = $this->buildQuote($items, $products, $address);
            $snapshot = $this->addressSnapshot($address);
            $transactionIds = [];

            // Satu transaksi dibuat untuk setiap penjual.
            foreach ($quote['groups'] as $group) {
                $transaction = Transaction::create([
                    'invoice_number' => $this->invoiceNumber(),
                    'buyer_id' => $user->id,
                    'seller_profile_id' => $group['seller']->id,
                    'shipping_recipient' => $address->recipient_name,
                    'shipping_phone' => $address->phone,
                    'shipping_address' => $snapshot,
                    'subtotal' => $group['subtotal'],
                    'shipping_cost' => $group['shipping_cost'],
                    'admin_fee' => $group['admin_fee'],
                    'total_amount' => $group['total'],
                    'status' => 'pending_payment',
                    'ordered_at' => now(),
                    'expires_at' => now()->addHours(
                        (int) config('marketplace.payment_expiry_hours')
                    ),
                ]);

                foreach ($group['items'] as $item) {
                    $product = $products[$item->product_id];

                    $transaction->details()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $item->quantity,
                        'subtotal' => (float) $product->price * $item->quantity,
                    ]);
                }

                $transactionIds[] = $transaction->id;
            }

            // Hapus item yang berhasil di-checkout dari keranjang.
            $cart->items()->whereIn('id', $items->pluck('id'))->delete();

            return $transactionIds;
        });

        return Transaction::with([
            'sellerProfile',
            'details',
            'latestPayment'
        ])
            ->whereIn('id', $ids)
            ->orderBy('id')
            ->get();
    }

    /** Teks alamat lengkap yang disimpan pada transaksi (salinan, tidak berubah bila alamat diedit). */
    public function addressSnapshot(Address $address): string
    {
        return trim(
            $address->full_address
            . ', Kec. ' . $address->district
            . ', ' . $address->city
            . ', ' . $address->province
            . ' ' . $address->postal_code
        );
    }

    private function assertAddressOwner(User $user, Address $address): void
    {
        if ((int) $address->user_id !== (int) $user->id) {
            throw ValidationException::withMessages([
                'address_id' => ['Alamat tidak ditemukan.'],
            ]);
        }
    }

    private function loadItems(Cart $cart, ?array $cartItemIds): Collection
    {
        $items = $cart->items()
            ->when($cartItemIds, fn ($q) => $q->whereIn('id', $cartItemIds))
            ->get();

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => ['Tidak ada item di keranjang untuk di-checkout.']
            ]);
        }

        return $items;
    }

    private function assertItemsAvailable(Collection $items, Collection $products): void
    {
        $errors = [];

        foreach ($items as $item) {
            $issue = $this->cartService->issueForProduct(
                $products->get($item->product_id),
                $item->quantity
            );

            if ($issue) {
                $errors[] = $issue;
            }
        }

        if ($errors) {
            throw ValidationException::withMessages(['cart' => $errors]);
        }
    }

    /**
     * @return array{groups: array<int, array<string,mixed>>, grand_total: float}
     */
    private function buildQuote(Collection $items, Collection $products, Address $address): array
    {
        $groupedItems = $items->groupBy(
            fn ($i) => $products[$i->product_id]->seller_profile_id
        );

        $sellers = SellerProfile::whereIn('id', $groupedItems->keys())->get()->keyBy('id');
        $adminFee = (float) config('marketplace.admin_fee');

        $groups = [];
        $grandTotal = 0.0;

        foreach ($groupedItems as $sellerId => $group) {
            $seller = $sellers[$sellerId];
            $subtotal = 0.0;
            $weightGram = 0;

            foreach ($group as $item) {
                $product = $products[$item->product_id];
                $subtotal += (float) $product->price * $item->quantity;
                $weightGram += (int) $product->weight_gram * $item->quantity;
            }

            $shipping = $this->shipping->quote(
                $weightGram,
                $seller->province,
                $seller->city,
                $address->province,
                $address->city,
            );

            $shippingCost = (float) $shipping['cost'];
            $total = $subtotal + $shippingCost + $adminFee;

            $groups[] = [
                'seller' => $seller,
                'items' => $group,
                'subtotal' => $subtotal,
                'weight_gram' => $weightGram,
                'shipping' => $shipping,
                'shipping_cost' => $shippingCost,
                'admin_fee' => $adminFee,
                'total' => $total,
            ];

            $grandTotal += $total;
        }

        return ['groups' => $groups, 'grand_total' => $grandTotal];
    }

    private function invoiceNumber(): string
    {
        do {
            $number = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Transaction::where('invoice_number', $number)->exists());

        return $number;
    }
}
