<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Address;
use App\Services\CheckoutService;
use App\Services\ShippingCalculator;
use Illuminate\Http\JsonResponse;

class CheckoutController extends Controller
{
    public function __construct(private CheckoutService $service)
    {
    }

    /**
     * Estimasi biaya (subtotal, ongkir, biaya admin, total) per toko
     * sebelum pembeli membuat pesanan. Tidak menyimpan apa pun.
     */
    public function estimate(CheckoutRequest $request): JsonResponse
    {
        $data = $request->validated();
        $address = Address::findOrFail((int) $data['address_id']);

        $quote = $this->service->quote(
            $request->user(),
            $address,
            $data['cart_item_ids'] ?? null
        );

        return response()->json([
            'grand_total' => (float) $quote['grand_total'],
            'stores' => array_map(fn (array $g) => [
                'seller_profile_id' => $g['seller']->id,
                'store_name' => $g['seller']->store_name,
                'store_city' => $g['seller']->city,
                'item_count' => $g['items']->count(),
                'weight_gram' => $g['weight_gram'],
                'subtotal' => (float) $g['subtotal'],
                'shipping_cost' => (float) $g['shipping_cost'],
                'shipping' => [
                    'zone' => $g['shipping']['zone'],
                    'zone_label' => ShippingCalculator::zoneLabel($g['shipping']['zone']),
                    'billable_kg' => $g['shipping']['billable_kg'],
                    'base_fee' => $g['shipping']['base_fee'],
                    'weight_fee' => $g['shipping']['weight_fee'],
                    'zone_fee' => $g['shipping']['zone_fee'],
                ],
                'admin_fee' => (float) $g['admin_fee'],
                'total' => (float) $g['total'],
            ], $quote['groups']),
        ]);
    }

    public function store(CheckoutRequest $request): JsonResponse
    {
        $data = $request->validated();
        $address = Address::findOrFail((int) $data['address_id']);

        $transactions = $this->service->checkout(
            $request->user(),
            $address,
            $data['cart_item_ids'] ?? null
        );

        return response()->json([
            'message' => 'Checkout berhasil. Lakukan pembayaran untuk setiap transaksi sebelum batas waktu.',
            'total_to_pay' => (float) $transactions->sum('total_amount'),
            'transactions' => TransactionResource::collection($transactions),
        ], 201);
    }
}
