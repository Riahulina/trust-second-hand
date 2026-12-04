<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitVerificationRequest;
use App\Http\Resources\SellerVerificationResource;
use App\Models\SellerProfile;
use App\Services\SellerVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SellerProfileController extends Controller
{
    public function __construct(private SellerVerificationService $service)
    {
    }

    /** Profil toko + status verifikasi terakhir. */
    public function show(Request $request): JsonResponse
    {
        $profile = $this->profile($request);
        $latest = $profile->verifications()->latest('id')->first();

        return response()->json([
            'profile' => $profile,
            'verification_status' => $latest?->status ?? 'not_submitted',
        ]);
    }

    /** Detail verifikasi terakhir (termasuk catatan admin jika ditolak / perlu revisi). */
    public function verification(Request $request): JsonResponse
    {
        $latest = $this->profile($request)->verifications()->latest('id')->first();

        return response()->json([
            'verification' => $latest ? new SellerVerificationResource($latest) : null,
            'can_submit' => ! $latest || in_array($latest->status, ['rejected', 'revision'], true),
        ]);
    }

    public function submitVerification(SubmitVerificationRequest $request): JsonResponse
    {
        $verification = $this->service->submit(
            $this->profile($request),
            $request->validated(),
            [
                'id_card' => $request->file('id_card'),
                'selfie' => $request->file('selfie'),
                'extra_document' => $request->file('extra_document'),
            ]
        );

        return response()->json([
            'message' => 'Pengajuan verifikasi berhasil dikirim dan menunggu pemeriksaan admin.',
            'verification' => new SellerVerificationResource($verification),
        ], 201);
    }

    /** Penjual mengaktifkan tokonya; hanya boleh jika verifikasi sudah disetujui. */
    public function activateStore(Request $request): JsonResponse
    {
        $profile = $this->profile($request);
        $latest = $profile->verifications()->latest('id')->first();

        if (! $latest || $latest->status !== 'approved') {
            return response()->json([
                'message' => 'Toko belum bisa diaktifkan. Verifikasi identitas harus disetujui admin terlebih dahulu.',
            ], 403);
        }

        $profile->update(['is_store_active' => true]);

        return response()->json(['message' => 'Toko berhasil diaktifkan.', 'profile' => $profile]);
    }

    public function deactivateStore(Request $request): JsonResponse
    {
        $profile = $this->profile($request);
        $profile->update(['is_store_active' => false]);

        return response()->json(['message' => 'Toko dinonaktifkan.', 'profile' => $profile]);
    }

    private function profile(Request $request): SellerProfile
    {
        return $request->user()->sellerProfile ?? abort(404, 'Profil toko tidak ditemukan.');
    }
}
