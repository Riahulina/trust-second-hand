<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuyerCartPageController extends Controller
{
    public function __construct(protected CartService $cartService) {}

    public function index(Request $request): View
    {
        abort_unless($request->user()?->isBuyer(), 403);

        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $summary = $this->cartService->summary($cart);

        return view('buyer.cart.index', compact('summary'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($request->user()?->isBuyer(), 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'action' => ['required', 'in:cart,buy_now'],
        ]);

        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);

        $cartItem = $cart->items()
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = (int) ($cartItem?->quantity ?? 0)
            + (int) $validated['quantity'];

        $issue = $this->cartService->issueForProduct($product, $newQuantity);

        if ($issue) {
            return back()->withErrors(['product' => $issue]);
        }

        if ($cartItem) {
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            $cartItem = $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
            ]);
        }

        if ($validated['action'] === 'buy_now') {
            session()->put('buyer_checkout_cart_item_ids', [$cartItem->id]);

            return redirect()
                ->route('buyer.checkout.index')
                ->with('success', 'Produk siap untuk checkout.');
        }

        return redirect()
            ->route('buyer.cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

        public function checkoutSelected(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isBuyer(), 403);

        $validated = $request->validate([
            'item_ids' => ['required', 'array', 'min:1'],
            'item_ids.*' => ['required', 'integer', 'distinct'],
        ], [
            'item_ids.required' => 'Pilih minimal satu produk untuk checkout.',
            'item_ids.min' => 'Pilih minimal satu produk untuk checkout.',
        ]);

        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);

        $selectedIds = $cart->items()
            ->whereIn('id', $validated['item_ids'])
            ->pluck('id')
            ->all();

        if (count($selectedIds) !== count($validated['item_ids'])) {
            return redirect()
                ->route('buyer.cart.index')
                ->with('error', 'Pilihan produk tidak valid. Silakan pilih ulang.');
        }

        session()->put('buyer_checkout_cart_item_ids', $selectedIds);

        return redirect()->route('buyer.checkout.index');
    }

    public function destroy(Request $request, int $item): RedirectResponse
    {
        abort_unless($request->user()?->isBuyer(), 403);

        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $cartItem = $cart->items()->whereKey($item)->firstOrFail();
        $cartItem->delete();

        return redirect()
            ->route('buyer.cart.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
