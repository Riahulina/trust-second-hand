<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Concerns\ResolvesSellerProfile;
use App\Http\Controllers\Controller;
use App\Http\Resources\RefundResource;
use App\Models\Refund;
use App\Services\RefundService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SellerRefundController extends Controller
{
    use ResolvesSellerProfile;

    public function __construct(private RefundService $refunds)
    {
    }

    private function mine(Request $request)
    {
        $profileId = $this->sellerProfile($request)->id;

        return Refund::whereHas('transaction', fn ($q) => $q->where('seller_profile_id', $profileId));
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate(['status' => ['nullable', 'in:requested,seller_responded,under_review,approved,rejected,completed']]);

        $refunds = $this->mine($request)
            ->with(['transaction', 'buyer', 'evidences'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('id')
            ->paginate(10);

        return RefundResource::collection($refunds);
    }

    public function show(Request $request, int $id): RefundResource
    {
        return new RefundResource($this->mine($request)->with(['transaction', 'buyer', 'evidences', 'logs.actor'])->findOrFail($id));
    }

    public function respond(Request $request, int $id): JsonResponse
    {
        $data = $request->validate(['response' => ['required', 'string', 'min:10', 'max:2000']], [
            'response.required' => 'Tanggapan wajib diisi.',
            'response.min' => 'Tanggapan minimal 10 karakter.',
        ]);

        $refund = $this->mine($request)->findOrFail($id);
        $this->refunds->respond($refund, $request->user(), $data['response']);

        return response()->json([
            'message' => 'Tanggapan terkirim. Admin akan memutuskan pengajuan ini.',
            'refund' => new RefundResource($refund->fresh(['transaction', 'buyer', 'evidences'])),
        ]);
    }

    public function evidence(Request $request, int $id, int $evidenceId): StreamedResponse
    {
        return $this->refunds->evidenceResponse($this->mine($request)->findOrFail($id), $evidenceId);
    }
}
