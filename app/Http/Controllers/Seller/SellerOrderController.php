<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Concerns\ResolvesSellerProfile;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SellerOrderController extends Controller
{
    use ResolvesSellerProfile;

    private const WITH = ['buyer', 'details', 'shipment', 'payout', 'refunds'];

    public function __construct(private OrderService $orders)
    {
    }

    /** Penjual hanya melihat pesanan yang sudah dibayar (pesanan belum bayar / batal sebelum bayar disembunyikan). */
    private function visibleOrders(Request $request)
    {
        return $this->sellerProfile($request)->transactions()
            ->where('status', '!=', 'pending_payment')
            ->where(fn ($q) => $q->where('status', '!=', 'cancelled')->orWhereNotNull('paid_at'));
    }

    /** Filter: ?status=&q=<invoice> */
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'status' => ['nullable', 'in:paid,processing,shipped,delivered,completed,cancelled,refund_requested,refunded'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $orders = $this->visibleOrders($request)
            ->with(['buyer', 'details', 'shipment'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $term) => $q->where('invoice_number', 'like', '%' . addcslashes($term, '%_\\') . '%'))
            ->latest('id')
            ->paginate(10);

        return OrderResource::collection($orders);
    }

    public function show(Request $request, int $id): OrderResource
    {
        return new OrderResource($this->visibleOrders($request)->with(self::WITH)->findOrFail($id));
    }

    public function process(Request $request, int $id): JsonResponse
    {
        $order = $this->visibleOrders($request)->findOrFail($id);
        $this->orders->process($order, $request->user());

        return response()->json([
            'message' => 'Pesanan sedang diproses.',
            'order' => new OrderResource($order->fresh(self::WITH)),
        ]);
    }
}
