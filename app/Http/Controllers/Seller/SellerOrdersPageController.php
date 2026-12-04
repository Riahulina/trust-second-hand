<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\Request;

class SellerOrdersPageController extends Controller
{
    public function __construct(private OrderService $orders)
    {
    }

    private function sellerProfile()
    {
        abort_unless(auth()->user()->role === 'seller', 403);

        return auth()->user()->sellerProfile
            ?? abort(404, 'Profil toko tidak ditemukan.');
    }

    public function index(Request $request)
    {
        $profile = $this->sellerProfile();

        $validStatuses = [
            'paid',
            'processing',
            'shipped',
            'delivered',
            'completed',
            'cancelled',
            'refund_requested',
            'refunded',
        ];

        $orders = $profile->transactions()
            ->with(['buyer', 'details', 'shipment'])
            ->where(function ($query) {
                $query->where('status', '!=', 'pending_payment')
                    ->where(function ($q) {
                        $q->where('status', '!=', 'cancelled')
                            ->orWhereNotNull('paid_at');
                    });
            })
            ->when(
                in_array($request->status, $validStatuses),
                fn ($query) => $query->where('status', $request->status)
            )
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('buyer', function ($buyer) use ($search) {
                            $buyer->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $statistics = [
            'all' => $profile->transactions()
                ->where('status', '!=', 'pending_payment')
                ->where(fn ($q) => $q->where('status', '!=', 'cancelled')
                    ->orWhereNotNull('paid_at'))
                ->count(),

            'paid' => $profile->transactions()->where('status', 'paid')->count(),

            'processing' => $profile->transactions()
                ->where('status', 'processing')->count(),

            'shipped' => $profile->transactions()
                ->where('status', 'shipped')->count(),

            'delivered' => $profile->transactions()->where('status', 'delivered')->count(),


            'completed' => $profile->transactions()
                ->where('status', 'completed')->count(),
        ];

        return view('seller.orders.daftar-pesanan-masuk', compact(
            'orders',
            'statistics'
        ));
    }

    public function process(Request $request, int $id)
    {
        $order = $this->sellerProfile()
            ->transactions()
            ->findOrFail($id);

        $this->orders->process($order, $request->user());

        return redirect()
            ->route('seller.orders.index')
            ->with('success', 'Pesanan berhasil mulai diproses.');
    }

    public function ship(Request $request, int $id)
    {
        $order = $this->sellerProfile()
            ->transactions()
            ->findOrFail($id);

        $this->orders->ship($order, $request->user());

        return redirect()
            ->route('seller.orders.index')
            ->with('success', 'Pesanan berhasil ditandai sudah dikirim.');
    }
}