<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\RefundResource;
use App\Models\Refund;
use App\Services\RefundService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminRefundController extends Controller
{
    private const WITH = ['transaction', 'buyer', 'evidences', 'logs.actor'];

    public function __construct(private RefundService $refunds)
    {
    }

    /** Filter: ?status=requested|seller_responded|under_review|approved|rejected|completed */
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate(['status' => ['nullable', 'in:requested,seller_responded,under_review,approved,rejected,completed']]);

        $refunds = Refund::with(['transaction', 'buyer', 'evidences'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('id')
            ->paginate(15);

        return RefundResource::collection($refunds);
    }

    public function show(int $id): RefundResource
    {
        return new RefundResource(Refund::with(self::WITH)->findOrFail($id));
    }

    public function review(Request $request, int $id): JsonResponse
    {
        $refund = $this->refunds->startReview(Refund::findOrFail($id), $request->user());

        return $this->respond($refund, 'Pengajuan mulai diperiksa.');
    }

    public function approve(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'refund_amount' => ['nullable', 'numeric', 'min:1'],
            'admin_decision_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $refund = $this->refunds->approve(
            Refund::findOrFail($id),
            $request->user(),
            isset($data['refund_amount']) ? (float) $data['refund_amount'] : null,
            $data['admin_decision_note'] ?? null
        );

        return $this->respond($refund, 'Refund disetujui. Transfer dana ke rekening pembeli, lalu tandai selesai.');
    }

    public function reject(Request $request, int $id): JsonResponse
    {
        $data = $request->validate(['admin_decision_note' => ['required', 'string', 'min:5', 'max:1000']], [
            'admin_decision_note.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $refund = $this->refunds->reject(Refund::findOrFail($id), $request->user(), $data['admin_decision_note']);

        return $this->respond($refund, 'Refund ditolak. Transaksi dilanjutkan ke penyelesaian.');
    }

    /** Dipanggil setelah admin benar-benar mentransfer dana ke rekening pembeli. */
    public function complete(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'reference' => ['required', 'string', 'max:100'],
            'restock' => ['sometimes', 'boolean'],
        ], [
            'reference.required' => 'Nomor referensi transfer wajib diisi.',
        ]);

        $refund = $this->refunds->complete(Refund::findOrFail($id), $request->user(), $data['reference'], (bool) ($data['restock'] ?? false));

        return $this->respond($refund, 'Refund selesai.');
    }

    public function evidence(int $id, int $evidenceId): StreamedResponse
    {
        return $this->refunds->evidenceResponse(Refund::findOrFail($id), $evidenceId);
    }

    private function respond(Refund $refund, string $message): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'refund' => new RefundResource($refund->fresh(self::WITH)),
        ]);
    }
}
