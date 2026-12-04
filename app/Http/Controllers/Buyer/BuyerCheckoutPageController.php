<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BuyerCheckoutPageController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected CheckoutService $checkoutService
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        abort_unless($request->user()?->isBuyer(), 403);

        $user = $request->user();
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        // Checkout biasa mengambil seluruh isi keranjang.
        // Beli Sekarang tetap mengambil item yang dipilih.
        if ($request->boolean('all')) {
            session()->forget('buyer_checkout_cart_item_ids');
            $selectedIds = null;
        } else {
            $selectedIds = session('buyer_checkout_cart_item_ids');

            if (is_array($selectedIds) && empty($selectedIds)) {
                session()->forget('buyer_checkout_cart_item_ids');
                $selectedIds = null;
            }
        }

        $itemsQuery = $cart->items()->with('product.sellerProfile');

        if (is_array($selectedIds)) {
            $itemsQuery->whereIn('id', $selectedIds);
        }

        $items = $itemsQuery->get();

        if ($items->isEmpty()) {
            return redirect()
                ->route('buyer.cart.index')
                ->with('error', 'Tidak ada produk yang dapat diproses untuk checkout.');
        }

        foreach ($items as $item) {
            $issue = $this->cartService->issueForProduct(
                $item->product,
                (int) $item->quantity
            );

            if ($issue) {
                return redirect()
                    ->route('buyer.cart.index')
                    ->with('error', $issue);
            }
        }

        $groups = $items->groupBy(
            fn ($item) => $item->product->seller_profile_id
        );

        $checkoutGroups = [];
        $grandTotal = 0;

        foreach ($groups as $sellerItems) {
            $subtotal = 0;

            foreach ($sellerItems as $item) {
                $subtotal += (float) $item->product->price * $item->quantity;
            }

            $checkoutGroups[] = [
                'seller' => $sellerItems->first()->product->sellerProfile,
                'items' => $sellerItems,
                'subtotal' => $subtotal,
                'shipping' => 0,
                'admin_fee' => 0,
                'total' => $subtotal,
            ];

            $grandTotal += $subtotal;
        }

        return view('buyer.checkout.index', compact(
            'checkoutGroups',
            'grandTotal'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isBuyer(), 403);

        $selectedIds = session('buyer_checkout_cart_item_ids');

        $transactions = $this->checkoutService->checkout(
            $request->user(),
            is_array($selectedIds) ? $selectedIds : null
        );

        session()->forget('buyer_checkout_cart_item_ids');

        $transactionIds = $transactions->pluck('id')->all();

        if (empty($transactionIds)) {
            return redirect()
                ->route('buyer.cart.index')
                ->with('error', 'Pesanan belum berhasil dibuat. Silakan coba kembali.');
        }

        return redirect()
            ->route('buyer.payment.show', $transactionIds[0])
            ->with('checkout_transaction_ids', $transactionIds)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
    }
}