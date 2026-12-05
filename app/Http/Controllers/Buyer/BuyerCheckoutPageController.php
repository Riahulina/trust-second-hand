<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddressRequest;
use App\Models\Address;
use App\Models\Cart;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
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

        // Alamat pengiriman: pilihan pembeli, atau alamat utama.
        $addresses = $user->addresses()->orderByDesc('is_default')->latest('id')->get();
        $address = $addresses->firstWhere('id', (int) $request->query('address_id'))
            ?? $addresses->first();

        $checkoutGroups = [];
        $grandTotal = 0;

        if ($address) {
            $quote = $this->checkoutService->quote(
                $user,
                $address,
                is_array($selectedIds) ? $selectedIds : null
            );

            $checkoutGroups = $quote['groups'];
            $grandTotal = $quote['grand_total'];
        }

        return view('buyer.checkout.index', compact(
            'checkoutGroups',
            'grandTotal',
            'addresses',
            'address'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isBuyer(), 403);

        $data = $request->validate([
            'address_id' => [
                'required', 'integer',
                Rule::exists('addresses', 'id')->where('user_id', $request->user()->id),
            ],
        ], [
            'address_id.required' => 'Alamat pengiriman wajib dipilih.',
            'address_id.exists' => 'Alamat tidak ditemukan.',
        ]);

        $selectedIds = session('buyer_checkout_cart_item_ids');

        $transactions = $this->checkoutService->checkout(
            $request->user(),
            Address::findOrFail((int) $data['address_id']),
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

    /** Menambah alamat baru langsung dari halaman checkout. */
    public function storeAddress(AddressRequest $request): RedirectResponse
    {
        abort_unless($request->user()?->isBuyer(), 403);

        $user = $request->user();
        $data = $request->validated();

        $address = DB::transaction(function () use ($user, $data) {
            // alamat pertama otomatis menjadi alamat utama
            $isDefault = ! $user->addresses()->exists() || ! empty($data['is_default']);

            if ($isDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            return $user->addresses()->create($data + ['is_default' => $isDefault]);
        });

        return redirect()
            ->route('buyer.checkout.index', ['address_id' => $address->id])
            ->with('success', 'Alamat berhasil ditambahkan.');
    }
}
