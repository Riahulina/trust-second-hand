<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerVerification;
use App\Services\SellerVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AdminSellerVerificationPageController extends Controller
{
    public function __construct(
        private SellerVerificationService $service
    ) {
    }

    /**
     * Daftar pengajuan verifikasi penjual.
     */
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                'in:pending,approved,rejected,revision',
            ],
        ]);

        $verifications = SellerVerification::with([
            'sellerProfile.user',
            'reviewer',
        ])
            ->when($filters['q'] ?? null, function ($query, $term) {
    $query->where(function ($search) use ($term) {
        $search->where('full_name', 'like', "%{$term}%")
            ->orWhereHas(
                'sellerProfile',
                function ($profile) use ($term) {
                    $profile->where(
                        'store_name',
                        'like',
                        "%{$term}%"
                    )->orWhereHas(
                        'user',
                        function ($user) use ($term) {
                            $user->where(
                                'name',
                                'like',
                                "%{$term}%"
                            )->orWhere(
                                'email',
                                'like',
                                "%{$term}%"
                            );
                        }
                    );
                }
            );

        if (preg_match('/^\d{16}$/', $term)) {
            $search->orWhere(
                'identity_number_hash',
                hash('sha256', $term)
            );
        }
    });
            })
            ->when(
                $filters['status'] ?? null,
                fn ($query, $status) =>
                    $query->where('status', $status)
            )
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => SellerVerification::count(),
            'pending' => SellerVerification::where(
                'status',
                'pending'
            )->count(),
            'approved' => SellerVerification::where(
                'status',
                'approved'
            )->count(),
            'rejected' => SellerVerification::where(
                'status',
                'rejected'
            )->count(),
            'revision' => SellerVerification::where(
                'status',
                'revision'
            )->count(),
        ];

        return view(
            'admin.seller-verifications.daftar-verifikasi-penjual',
            compact('verifications', 'stats', 'filters')
        );
    }

    /**
     * Detail pengajuan verifikasi.
     */
    public function show(
        Request $request,
        SellerVerification $verification
    ): View {
        abort_unless($request->user()?->isAdmin(), 403);

        $verification->load([
            'sellerProfile.user',
            'reviewer',
        ]);

        return view(
            'admin.seller-verifications.detail-verifikasi-penjual',
            compact('verification')
        );
    }

    /**
     * Menampilkan dokumen privat milik penjual.
     * Hanya admin yang dapat mengakses dokumen.
     */
    public function document(
        Request $request,
        SellerVerification $verification,
        string $type
    ): Response {
        abort_unless($request->user()?->isAdmin(), 403);

        $path = match ($type) {
            'id_card' => $verification->id_card_path,
            'selfie' => $verification->selfie_path,
            'extra' => $verification->extra_document_path,
            default => null,
        };

        $disk = Storage::disk('local');

        abort_if(
            ! $path || ! $disk->exists($path),
            404,
            'Dokumen tidak ditemukan.'
        );

        $mimeType = $disk->mimeType($path);

        abort_unless(
            in_array($mimeType, [
                'image/jpeg',
                'image/png',
                'image/webp',
                'application/pdf',
            ], true),
            415,
            'Format dokumen tidak didukung.'
        );

        // Ambil isi file langsung dari penyimpanan privat.
        $contents = $disk->get($path);

        abort_if(
            $contents === '',
            404,
            'Isi dokumen kosong.'
        );

        // Bersihkan output buffer sebelum mengirim dokumen.
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response($contents, 200, [
            'Content-Type' => $mimeType,
            'Content-Length' => (string) strlen($contents),
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
        ]);
    }

    /**
     * Menyetujui pengajuan verifikasi.
     */
    public function approve(
        Request $request,
        SellerVerification $verification
    ): RedirectResponse {
        abort_unless($request->user()?->isAdmin(), 403);

        $data = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->service->decide(
            $verification,
            $request->user(),
            'approved',
            $data['admin_note'] ?? null
        );

        return redirect()
            ->route(
                'admin.seller-verifications.show',
                $verification->id
            )
            ->with(
                'success',
                'Pengajuan verifikasi berhasil disetujui.'
            );
    }

    /**
     * Menolak pengajuan verifikasi.
     */
    public function reject(
        Request $request,
        SellerVerification $verification
    ): RedirectResponse {
        abort_unless($request->user()?->isAdmin(), 403);

        $data = $request->validate([
            'admin_note' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ]);

        $this->service->decide(
            $verification,
            $request->user(),
            'rejected',
            $data['admin_note']
        );

        return redirect()
            ->route(
                'admin.seller-verifications.show',
                $verification->id
            )
            ->with(
                'success',
                'Pengajuan verifikasi berhasil ditolak.'
            );
    }

    /**
     * Meminta penjual memperbaiki pengajuan.
     */
    public function revision(
        Request $request,
        SellerVerification $verification
    ): RedirectResponse {
        abort_unless($request->user()?->isAdmin(), 403);

        $data = $request->validate([
            'admin_note' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ]);

        $this->service->decide(
            $verification,
            $request->user(),
            'revision',
            $data['admin_note']
        );

        return redirect()
            ->route(
                'admin.seller-verifications.show',
                $verification->id
            )
            ->with(
                'success',
                'Pengajuan dikembalikan kepada penjual untuk diperbaiki.'
            );
    }
}
