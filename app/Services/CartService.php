<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\Storage;

class CartService
{
    /**
     * Stok yang masih bisa dipesan = stok di database dikurangi jumlah yang
     * "dipegang" transaksi lain yang menunggu pembayaran dan belum kedaluwarsa.
     * Stok sebenarnya baru dikurangi saat pembayaran berhasil.
     */
    public function availableStock(Product $product, ?int $ignoreTransactionId = null): int
    {
        $reserved = TransactionDetail::query()
            ->where('product_id', $product->id)
            ->whereHas('transaction', function ($q) use ($ignoreTransactionId) {
                $q->where('status', 'pending_payment')->where('expires_at', '>', now());

                if ($ignoreTransactionId) {
                    $q->where('id', '!=', $ignoreTransactionId);
                }
            })
            ->sum('quantity');

        return max(0, $product->stock - (int) $reserved);
    }

    /** Mengembalikan pesan masalah, atau null jika produk boleh dibeli sejumlah $qty. */
    public function issueForProduct(?Product $product, int $qty, ?int $ignoreTransactionId = null): ?string
    {
        if (! $product) {
            return 'Produk sudah tidak tersedia.';
        }

        $product->loadMissing(['sellerProfile', 'category']);

        if ($product->status !== 'active') {
            return "Produk \"{$product->name}\" sedang tidak dijual.";
        }

        if (! $product->sellerProfile?->is_store_active) {
            return "Toko penjual \"{$product->name}\" sedang tidak aktif.";
        }

        if (! $product->category?->is_active) {
            return "Produk \"{$product->name}\" sedang tidak tersedia.";
        }

        $available = $this->availableStock($product, $ignoreTransactionId);

        if ($available < $qty) {
            return $available <= 0
                ? "Stok \"{$product->name}\" habis."
                : "Stok \"{$product->name}\" tersisa {$available}.";
        }

        return null;
    }

    /** Isi keranjang dikelompokkan per penjual, lengkap dengan status ketersediaan tiap item. */
    public function summary(Cart $cart): array
    {
        $items = $cart->items()
            ->with(['product.sellerProfile', 'product.category', 'product.primaryImage'])
            ->orderBy('id')
            ->get();

        $groups = [];
        $total = 0;
        $hasIssues = false;

        foreach ($items as $item) {
            $product = $item->product;   // null jika produk sudah dihapus (soft delete)
            $issue = $this->issueForProduct($product, $item->quantity);
            $price = $product ? (float) $product->price : 0.0;
            $subtotal = $price * $item->quantity;
            $key = $product?->seller_profile_id ?? 0;

            $groups[$key] ??= [
                'seller' => $product
                    ? [
                        'id' => $product->sellerProfile?->id,
                        'store_name' => $product->sellerProfile?->store_name,
                        'store_slug' => $product->sellerProfile?->store_slug,
                    ]
                    : ['id' => null, 'store_name' => 'Produk tidak tersedia', 'store_slug' => null],
                'items' => [],
                'subtotal' => 0,
            ];

            $groups[$key]['items'][] = [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'name' => $product?->name,
                'slug' => $product?->slug,
                'thumbnail' => $product?->primaryImage
                    ? Storage::disk('public')->url($product->primaryImage->image_path)
                    : null,
                'price' => $price,
                'quantity' => $item->quantity,
                'subtotal' => $subtotal,
                'available' => $issue === null,
                'issue' => $issue,
            ];

            if ($issue === null) {
                $groups[$key]['subtotal'] += $subtotal;
                $total += $subtotal;
            } else {
                $hasIssues = true;
            }
        }

        return [
            'groups' => array_values($groups),
            'total_available' => $total,
            'has_issues' => $hasIssues,
        ];
    }
}
