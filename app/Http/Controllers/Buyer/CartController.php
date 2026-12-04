<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function __construct(private CartService $service)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json(['cart' => $this->service->summary($this->cart($request))]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::find($data['product_id']);   // produk yang sudah dihapus tidak ditemukan

        if (! $product) {
            throw ValidationException::withMessages(['product_id' => ['Produk tidak ditemukan.']]);
        }

        $cart = $this->cart($request);
        $item = $cart->items()->where('product_id', $product->id)->first();
        $newQty = ($item?->quantity ?? 0) + $data['quantity'];

        if ($issue = $this->service->issueForProduct($product, $newQty)) {
            throw ValidationException::withMessages(['product_id' => [$issue]]);
        }

        $item
            ? $item->update(['quantity' => $newQty])
            : $cart->items()->create(['product_id' => $product->id, 'quantity' => $newQty]);

        return response()->json([
            'message' => 'Produk ditambahkan ke keranjang.',
            'cart' => $this->service->summary($cart),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);

        $cart = $this->cart($request);
        $item = $cart->items()->findOrFail($id);

        if ($issue = $this->service->issueForProduct($item->product, $data['quantity'])) {
            throw ValidationException::withMessages(['quantity' => [$issue]]);
        }

        $item->update(['quantity' => $data['quantity']]);

        return response()->json(['message' => 'Jumlah diperbarui.', 'cart' => $this->service->summary($cart)]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $cart = $this->cart($request);
        $cart->items()->findOrFail($id)->delete();

        return response()->json(['message' => 'Item dihapus.', 'cart' => $this->service->summary($cart)]);
    }

    public function clear(Request $request): JsonResponse
    {
        $cart = $this->cart($request);
        $cart->items()->delete();

        return response()->json(['message' => 'Keranjang dikosongkan.', 'cart' => $this->service->summary($cart)]);
    }

    private function cart(Request $request): Cart
    {
        return Cart::firstOrCreate(['user_id' => $request->user()->id]);
    }
}
