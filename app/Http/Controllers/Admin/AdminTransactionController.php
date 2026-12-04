<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** Monitoring seluruh transaksi di platform. */
class AdminTransactionController extends Controller
{
    /** Filter: ?status=&seller=<store_slug>&buyer_id=&q=<invoice>&from=YYYY-MM-DD&to=YYYY-MM-DD */
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'status' => ['nullable', 'in:pending_payment,paid,processing,shipped,delivered,completed,cancelled,refund_requested,refunded'],
            'seller' => ['nullable', 'string', 'max:255'],
            'buyer_id' => ['nullable', 'integer'],
            'q' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $transactions = Transaction::with(['buyer', 'sellerProfile', 'details', 'shipment', 'latestPayment'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->seller, fn ($q, $s) => $q->whereHas('sellerProfile', fn ($w) => $w->where('store_slug', $s)))
            ->when($request->buyer_id, fn ($q, $id) => $q->where('buyer_id', $id))
            ->when($request->q, fn ($q, $term) => $q->where('invoice_number', 'like', '%' . addcslashes($term, '%_\\') . '%'))
            ->when($request->from, fn ($q, $d) => $q->whereDate('ordered_at', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('ordered_at', '<=', $d))
            ->latest('id')
            ->paginate(15);

        return OrderResource::collection($transactions);
    }

    public function show(int $id): OrderResource
    {
        return new OrderResource(
            Transaction::with(['buyer', 'sellerProfile', 'details', 'shipment', 'latestPayment', 'payout', 'refunds'])->findOrFail($id)
        );
    }
}
