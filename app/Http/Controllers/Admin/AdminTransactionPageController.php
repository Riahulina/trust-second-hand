<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminTransactionPageController extends Controller
{
    /**
     * Menampilkan daftar transaksi.
     */
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                'in:pending_payment,paid,processing,shipped,delivered,completed,cancelled,refund_requested,refunded',
            ],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = Transaction::with([
            'buyer',
            'sellerProfile.user',
            'latestPayment',
            'shipment',
        ]);

        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($builder) use ($keyword) {
                $builder->where('invoice_number', 'like', "%{$keyword}%")
                    ->orWhereHas('buyer', function ($buyerQuery) use ($keyword) {
                        $buyerQuery->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('sellerProfile', function ($sellerQuery) use ($keyword) {
                        $sellerQuery->where('store_name', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from')) {
            $query->whereDate('ordered_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('ordered_at', '<=', $request->to);
        }

        $transactions = $query->latest('id')
            ->paginate(10)
            ->withQueryString();

        $statistics = [
            'total' => Transaction::count(),
            'pending_payment' => Transaction::where('status', 'pending_payment')->count(),
            'processing' => Transaction::where('status', 'processing')->count(),
            'shipped' => Transaction::where('status', 'shipped')->count(),
            'completed' => Transaction::where('status', 'completed')->count(),
            'refund_requested' => Transaction::where('status', 'refund_requested')->count(),
        ];

        return view('admin.transactions.daftar-transaksi', compact(
            'transactions',
            'statistics'
        ));
    }

    /**
     * Menampilkan detail transaksi.
     */
    public function show(Request $request, Transaction $transaction): View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $transaction->load([
            'buyer',
            'sellerProfile.user',
            'details.product.primaryImage',
            'latestPayment',
            'shipment',
            'refunds',
        ]);

        return view('admin.transactions.detail-transaksi', compact('transaction'));
    }

    /**
     * Admin menyelesaikan transaksi yang sudah diterima pembeli.
     */
    public function complete(
        Request $request,
        Transaction $transaction,
        OrderService $orders
    ): RedirectResponse {
        abort_unless($request->user()?->isAdmin(), 403);

        $orders->complete(
            $transaction,
            $request->user(),
            'order.admin_completed'
        );

        return redirect()
            ->route('admin.transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil diselesaikan. Pendapatan penjual sudah dicatat.');
    }
}
