<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerWithdrawalRequest;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class AdminPayoutPageController extends Controller
{
    /**
     * Menampilkan daftar pengajuan pencairan dari penjual.
     */
    public function index(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:pending,processing,paid,failed'],
        ]);

        $baseQuery = SellerWithdrawalRequest::query();

        $payouts = (clone $baseQuery)
            ->with([
                'sellerProfile.user',
                'bankAccount',
                'paidBy',
            ])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);

                $query->where(function ($builder) use ($keyword) {
                    $builder->whereHas('sellerProfile', function ($sellerQuery) use ($keyword) {
                        $sellerQuery
                            ->where('store_name', 'like', "%{$keyword}%")
                            ->orWhere('store_slug', 'like', "%{$keyword}%");
                    })
                    ->orWhere('account_holder', 'like', "%{$keyword}%")
                    ->orWhere('account_number', 'like', "%{$keyword}%")
                    ->orWhere('reference', 'like', "%{$keyword}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $statistics = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'processing' => (clone $baseQuery)->where('status', 'processing')->count(),
            'paid' => (clone $baseQuery)->where('status', 'paid')->count(),
            'failed' => (clone $baseQuery)->where('status', 'failed')->count(),
            'total_paid' => (clone $baseQuery)
                ->where('status', 'paid')
                ->sum('amount'),
        ];

        return view('admin.payouts.daftar-pencairan', [
            'payouts' => $payouts,
            'statistics' => $statistics,
            'selectedStatus' => $request->status,
            'keyword' => $request->q,
        ]);
    }

    /**
     * Admin mulai memproses pengajuan penjual.
     */
    public function process(Request $request, int $id)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $this->transition(
            $request,
            $id,
            ['pending'],
            'processing',
            [],
            'payout.processing',
            "Pengajuan pencairan #{$id} mulai diproses admin."
        );

        return back()->with('success', 'Pengajuan pencairan mulai diproses.');
    }

    /**
     * Admin mengonfirmasi transfer yang sudah dilakukan.
     */
    public function markPaid(Request $request, int $id)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $data = $request->validate([
            'reference' => ['required', 'string', 'max:100'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'reference.required' => 'Nomor referensi transfer wajib diisi.',
            'proof.required' => 'Bukti transfer wajib diunggah.',
            'proof.mimes' => 'Bukti transfer harus berupa JPG, JPEG, PNG, atau PDF.',
            'proof.max' => 'Ukuran bukti transfer maksimal 5 MB.',
        ]);

        $proofPath = $request->file('proof')->store('payout-proofs', 'public');

        try {
            $this->transition(
                $request,
                $id,
                ['processing'],
                'paid',
                [
                    'reference' => $data['reference'],
                    'proof_path' => $proofPath,
                    'paid_at' => now(),
                    'paid_by' => $request->user()->id,
                    'note' => null,
                ],
                'payout.paid',
                "Pengajuan pencairan #{$id} dikonfirmasi sudah ditransfer."
            );
        } catch (Throwable $e) {
            Storage::disk('public')->delete($proofPath);
            throw $e;
        }

        return back()->with('success', 'Pengajuan pencairan berhasil dikonfirmasi sudah ditransfer.');
    }

    /**
     * Admin menandai pengajuan pencairan gagal.
     */
    public function markFailed(Request $request, int $id)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $data = $request->validate([
            'note' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'note.required' => 'Alasan kegagalan wajib diisi.',
            'note.min' => 'Alasan kegagalan minimal 5 karakter.',
        ]);

        $this->transition(
            $request,
            $id,
            ['processing'],
            'failed',
            ['note' => $data['note']],
            'payout.failed',
            "Pengajuan pencairan #{$id} ditandai gagal."
        );

        return back()->with('success', 'Pengajuan pencairan berhasil ditandai gagal. Saldo yang dialokasikan tersedia kembali.');
    }

    /**
     * Mengubah status pengajuan dengan pemeriksaan status sebelumnya.
     */
    private function transition(
        Request $request,
        int $id,
        array $allowedStatuses,
        string $newStatus,
        array $attributes,
        string $action,
        string $description
    ): SellerWithdrawalRequest {
        return DB::transaction(function () use (
            $request,
            $id,
            $allowedStatuses,
            $newStatus,
            $attributes,
            $action,
            $description
        ) {
            $withdrawal = SellerWithdrawalRequest::lockForUpdate()
                ->findOrFail($id);

            if (! in_array($withdrawal->status, $allowedStatuses, true)) {
                throw ValidationException::withMessages([
                    'status' => [
                        "Pengajuan berstatus {$withdrawal->status} tidak dapat diubah menjadi {$newStatus}.",
                    ],
                ]);
            }

            if (
                in_array($newStatus, ['processing', 'paid'], true)
                && (
                    blank($withdrawal->bank_name)
                    || blank($withdrawal->account_number)
                    || blank($withdrawal->account_holder)
                )
            ) {
                throw ValidationException::withMessages([
                    'status' => ['Informasi rekening tujuan pada pengajuan tidak lengkap.'],
                ]);
            }

            $withdrawal->update(array_merge(
                ['status' => $newStatus],
                $attributes
            ));

            ActivityLogger::log(
                $request->user(),
                $action,
                $withdrawal,
                $description,
                array_map(
                    fn ($value) => (string) $value,
                    $attributes
                )
            );

            return $withdrawal;
        });
    }
}
