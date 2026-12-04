<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Resources\TransactionResource;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $orders)
    {
    }

    /** "Barang sudah saya terima": membuka jendela refund. shipped -> delivered */
    public function receive(Request $request, int $id): JsonResponse
    {
        $transaction = $request->user()->transactions()->findOrFail($id);
        $this->orders->confirmReceived($transaction, $request->user(), 'order.received_by_buyer');

        return response()->json([
            'message' => 'Terima kasih. Anda masih bisa mengajukan refund selama ' . config('marketplace.refund_window_days') . ' hari bila barang bermasalah.',
            'transaction' => new TransactionResource($transaction->fresh(['sellerProfile', 'details'])),
        ]);
    }

    /** "Pesanan selesai": dana diteruskan ke penjual dan jendela refund ditutup. delivered -> completed */
    public function complete(Request $request, int $id): JsonResponse
    {
        $transaction = $request->user()->transactions()->findOrFail($id);
        $this->orders->complete($transaction, $request->user(), 'order.completed_by_buyer');

        return response()->json([
            'message' => 'Transaksi selesai.',
            'transaction' => new TransactionResource($transaction->fresh(['sellerProfile', 'details'])),
        ]);
    }
}
