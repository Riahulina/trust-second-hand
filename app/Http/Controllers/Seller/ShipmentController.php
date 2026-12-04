<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Concerns\ResolvesSellerProfile;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    use ResolvesSellerProfile;

    public function __construct(private OrderService $orders)
    {
    }

    public function ship(Request $request, int $id): JsonResponse
    {
        $order = $this->sellerProfile($request)
            ->transactions()
            ->findOrFail($id);

        $this->orders->ship($order, $request->user());

        return response()->json([
            'message' => 'Barang berhasil ditandai sudah dikirim.',
            'order' => new OrderResource(
                $order->fresh(['buyer', 'details', 'shipment'])
            ),
        ]);
    }
}