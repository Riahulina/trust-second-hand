<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Refund;
use App\Services\RefundService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminRefundPageController extends Controller
{
    public function __construct(private RefundService $refunds)
    {
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAdmin(), 403);
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:requested,seller_responded,under_review,approved,rejected,completed'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = Refund::with(['transaction', 'buyer']);

        if (!empty($filters['q'])) {
            $keyword = $filters['q'];

            $query->where(function ($search) use ($keyword) {
                $search->where('reason_type', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhereHas('transaction', function ($transaction) use ($keyword) {
                        $transaction->where('invoice_number', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('buyer', function ($buyer) use ($keyword) {
                        $buyer->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%");
                    });
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['from'])) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        $refunds = $query->latest('id')
            ->paginate(10)
            ->withQueryString();

        $statistics = [
            'total' => Refund::count(),
            'requested' => Refund::where('status', 'requested')->count(),
            'seller_responded' => Refund::where('status', 'seller_responded')->count(),
            'under_review' => Refund::where('status', 'under_review')->count(),
            'approved' => Refund::where('status', 'approved')->count(),
            'rejected' => Refund::where('status', 'rejected')->count(),
            'completed' => Refund::where('status', 'completed')->count(),
        ];

        return view('admin.refunds.daftar-refund', compact(
            'refunds',
            'statistics'
        ));
    }

    public function show(Request $request, int $id): View
    {
        $this->authorizeAdmin($request);

        $refund = Refund::with([
            'transaction.buyer',
            'transaction.sellerProfile.user',
            'buyer',
            'evidences',
            'logs.actor',
            'decider',
        ])->findOrFail($id);

        return view('admin.refunds.detail-refund', compact('refund'));
    }

    public function evidence(
        Request $request,
        int $id,
        int $evidenceId
    ): StreamedResponse {
        $this->authorizeAdmin($request);

        $refund = Refund::findOrFail($id);

        return $this->refunds->evidenceResponse($refund, $evidenceId);
    }

    public function review(Request $request, int $id): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $refund = Refund::findOrFail($id);

        $this->refunds->startReview($refund, $request->user());

        return redirect()
            ->route('admin.refunds.show', $id)
            ->with('success', 'Pengajuan refund mulai diperiksa.');
    }

    public function approve(Request $request, int $id): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'refund_amount' => ['nullable', 'numeric', 'min:1'],
            'admin_decision_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->refunds->approve(
            Refund::findOrFail($id),
            $request->user(),
            isset($data['refund_amount'])
                ? (float) $data['refund_amount']
                : null,
            $data['admin_decision_note'] ?? null
        );

        return redirect()
            ->route('admin.refunds.show', $id)
            ->with('success', 'Refund disetujui. Silakan transfer dana ke rekening pembeli.');
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'admin_decision_note' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'admin_decision_note.required' => 'Alasan penolakan wajib diisi.',
            'admin_decision_note.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $this->refunds->reject(
            Refund::findOrFail($id),
            $request->user(),
            $data['admin_decision_note']
        );

        return redirect()
            ->route('admin.refunds.show', $id)
            ->with('success', 'Refund ditolak dan transaksi dilanjutkan.');
    }

    public function complete(Request $request, int $id): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'reference' => ['required', 'string', 'max:100'],
            'restock' => ['sometimes', 'boolean'],
        ], [
            'reference.required' => 'Nomor referensi transfer wajib diisi.',
        ]);

        $this->refunds->complete(
            Refund::findOrFail($id),
            $request->user(),
            $data['reference'],
            (bool) ($data['restock'] ?? false)
        );

        return redirect()
            ->route('admin.refunds.show', $id)
            ->with('success', 'Refund berhasil diselesaikan.');
    }
}