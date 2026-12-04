<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\Request;

class BuyerOrdersPageController extends Controller
{
    public function __construct(private OrderService $orders)
    {
    }

    private array $statusGroups = [
        'belum_dibayar' => ['pending_payment'],
        'diproses' => ['paid', 'processing'],
        'dikirim' => ['shipped', 'delivered'],
        'selesai' => ['completed'],
        'dibatalkan' => ['cancelled', 'refund_requested', 'refunded'],
    ];

    public function index(Request $request)
    {
        $tabs = [
            'semua' => 'Semua Pesanan',
            'belum_dibayar' => 'Belum Dibayar',
            'diproses' => 'Diproses',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $activeTab = $request->query('status', 'semua');

        if (! array_key_exists($activeTab, $tabs)) {
            $activeTab = 'semua';
        }

        $baseQuery = \App\Models\Transaction::query()
            ->where('buyer_id', $request->user()->id);

        $counts = [
            'semua' => (clone $baseQuery)->count(),
        ];

        foreach ($this->statusGroups as $key => $statuses) {
            $counts[$key] = (clone $baseQuery)
                ->whereIn('status', $statuses)
                ->count();
        }

        $ordersQuery = (clone $baseQuery)
            ->with(['details', 'latestPayment'])
            ->latest('id');

        if ($activeTab !== 'semua') {
            $ordersQuery->whereIn(
                'status',
                $this->statusGroups[$activeTab]
            );
        }

        $orders = $ordersQuery->paginate(8)->withQueryString();

        return view('buyer.orders.daftar-pesanan', compact(
            'tabs',
            'activeTab',
            'counts',
            'orders'
        ));
    }

    public function receive(Request $request, int $id)
    {
        $transaction = $request->user()
            ->transactions()
            ->findOrFail($id);

        $this->orders->confirmReceived(
            $transaction,
            $request->user(),
            'order.received_by_buyer'
        );

        return redirect()
            ->route('buyer.orders.index')
            ->with('success', 'Barang berhasil dikonfirmasi sudah diterima.');
    }
}