<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Http\Resources\TransactionResource;
use App\Services\CheckoutService;
use Illuminate\Http\JsonResponse;

class CheckoutController extends Controller
{
    public function __construct(private CheckoutService $service)
    {
    }

    public function store(CheckoutRequest $request): JsonResponse
    {
        $data = $request->validated();

        $transactions = $this->service->checkout(
            $request->user(),
            (int) $data['address_id'],
            $data['cart_item_ids'] ?? null
        );

        return response()->json([
            'message' => 'Checkout berhasil. Lakukan pembayaran untuk setiap transaksi sebelum batas waktu.',
            'total_to_pay' => (float) $transactions->sum('total_amount'),
            'transactions' => TransactionResource::collection($transactions),
        ], 201);
    }
}
