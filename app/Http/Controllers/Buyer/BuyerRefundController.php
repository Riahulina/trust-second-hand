<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\RefundRequest;
use App\Http\Resources\RefundResource;
use App\Services\RefundService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BuyerRefundController extends Controller
{
    public function __construct(private RefundService $refunds)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $refunds = $request->user()->refunds()->with(['transaction', 'evidences'])->latest('id')->paginate(10);

        return RefundResource::collection($refunds);
    }

    public function show(Request $request, int $id): RefundResource
    {
        return new RefundResource(
            $request->user()->refunds()->with(['transaction', 'evidences', 'logs.actor'])->findOrFail($id)
        );
    }

    /** Multipart: reason_type, description, refund_bank_*, evidence[] */
    public function store(RefundRequest $request, int $transactionId): JsonResponse
    {
        $transaction = $request->user()->transactions()->findOrFail($transactionId);

        $refund = $this->refunds->request(
            $transaction,
            $request->user(),
            $request->validated(),
            $request->file('evidence', [])
        );

        return response()->json([
            'message' => 'Pengajuan refund terkirim. Penjual diminta menanggapi, lalu admin akan memutuskan.',
            'refund' => new RefundResource($refund->load(['transaction'])),
        ], 201);
    }

    public function evidence(Request $request, int $id, int $evidenceId): StreamedResponse
    {
        return $this->refunds->evidenceResponse($request->user()->refunds()->findOrFail($id), $evidenceId);
    }
}
