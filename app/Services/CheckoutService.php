<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(private CartService $cartService)
    {
    }

    /**
     * Membuat satu transaksi per penjual dari isi keranjang.
     * Tidak memerlukan alamat pengiriman.
     *
     * @param int[]|null $cartItemIds null = semua item keranjang
     * @return Collection<int, Transaction>
     */
    public function checkout(User $user, ?array $cartItemIds = null): Collection
    {
        $ids = DB::transaction(function () use ($user, $cartItemIds) {
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);

            $items = $cart->items()
                ->when($cartItemIds, fn ($q) => $q->whereIn('id', $cartItemIds))
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => ['Tidak ada item di keranjang untuk di-checkout.']
                ]);
            }

            // Kunci baris produk agar pengecekan stok aman.
            $products = Product::whereIn('id', $items->pluck('product_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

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

            $transactionIds = [];

            // Satu transaksi dibuat untuk setiap penjual.
            foreach ($items->groupBy(
                fn ($i) => $products[$i->product_id]->seller_profile_id
            ) as $sellerId => $group) {

                $subtotal = 0;

                foreach ($group as $item) {
                    $product = $products[$item->product_id];
                    $subtotal += (float) $product->price * $item->quantity;
                }

                $transaction = Transaction::create([
                    'invoice_number' => $this->invoiceNumber(),
                    'buyer_id' => $user->id,
                    'seller_profile_id' => $sellerId,
                    'shipping_recipient' => null,
                    'shipping_phone' => null,
                    'shipping_address' => null,
                    'subtotal' => $subtotal,
                    'shipping_cost' => 0,
                    'admin_fee' => 0,
                    'total_amount' => $subtotal,
                    'status' => 'pending_payment',
                    'ordered_at' => now(),
                    'expires_at' => now()->addHours(
                        (int) config('marketplace.payment_expiry_hours')
                    ),
                ]);

                foreach ($group as $item) {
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

    private function invoiceNumber(): string
    {
        do {
            $number = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Transaction::where('invoice_number', $number)->exists());

        return $number;
    }
}