<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    private const DETAIL = ['sellerProfile', 'details', 'latestPayment', 'shipment', 'refunds', 'review'];

    public function __construct(private PaymentService $payments)
    {
    }

    /** Filter: ?status=pending_payment|paid|processing|shipped|delivered|completed|cancelled|refund_requested|refunded */
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'status' => ['nullable', 'in:pending_payment,paid,processing,shipped,delivered,completed,cancelled,refund_requested,refunded'],
        ]);

        $transactions = $request->user()->transactions()
            ->with(['sellerProfile', 'details', 'latestPayment'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('id')
            ->paginate(10);

        return TransactionResource::collection($transactions);
    }

    public function show(Request $request, int $id): TransactionResource
    {
        $transaction = $request->user()->transactions()->with(self::DETAIL)->findOrFail($id);

        return new TransactionResource($transaction);
    }

    public function cancel(Request $request, int $id): JsonResponse
    {
        $transaction = $request->user()->transactions()->findOrFail($id);

        $cancelled = $this->payments->cancelPendingTransaction(
            $transaction, 'failed', 'transaction.cancelled_by_buyer', $request->user()
        );

        if (! $cancelled) {
            throw ValidationException::withMessages([
                'transaction' => ['Hanya transaksi yang menunggu pembayaran yang bisa dibatalkan.'],
            ]);
        }

        return response()->json([
            'message' => 'Transaksi dibatalkan.',
            'transaction' => new TransactionResource($transaction->fresh(self::DETAIL)),
        ]);
    }
}
