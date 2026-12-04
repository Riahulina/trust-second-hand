<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\SellerVerificationResource;
use App\Models\SellerVerification;
use App\Services\SellerVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SellerVerificationController extends Controller
{
    public function __construct(private SellerVerificationService $service)
    {
    }

    /** Daftar pengajuan. Filter: ?status=pending|approved|rejected|revision */
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate(['status' => ['nullable', 'in:pending,approved,rejected,revision']]);

        $verifications = SellerVerification::with(['sellerProfile.user', 'reviewer'])
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest('id')
            ->paginate(15);

        return SellerVerificationResource::collection($verifications);
    }

    public function show(SellerVerification $verification): SellerVerificationResource
    {
        return new SellerVerificationResource($verification->load(['sellerProfile.user', 'reviewer']));
    }

    /** Menampilkan dokumen (hanya admin, butuh token). type: id_card | selfie | extra */
    public function document(SellerVerification $verification, string $type): StreamedResponse
    {
        $path = match ($type) {
            'id_card' => $verification->id_card_path,
            'selfie' => $verification->selfie_path,
            'extra' => $verification->extra_document_path,
            default => null,
        };

        abort_if(! $path || ! Storage::disk('local')->exists($path), 404, 'Dokumen tidak ditemukan.');

        return Storage::disk('local')->response($path);
    }

    public function approve(Request $request, SellerVerification $verification): JsonResponse
    {
        $data = $request->validate(['admin_note' => ['nullable', 'string', 'max:1000']]);

        return $this->respond(
            $this->service->decide($verification, $request->user(), 'approved', $data['admin_note'] ?? null),
            'Pengajuan disetujui. Penjual sekarang dapat mengaktifkan tokonya.'
        );
    }

    public function reject(Request $request, SellerVerification $verification): JsonResponse
    {
        $data = $request->validate(['admin_note' => ['required', 'string', 'min:5', 'max:1000']]);

        return $this->respond(
            $this->service->decide($verification, $request->user(), 'rejected', $data['admin_note']),
            'Pengajuan ditolak.'
        );
    }

    public function revision(Request $request, SellerVerification $verification): JsonResponse
    {
        $data = $request->validate(['admin_note' => ['required', 'string', 'min:5', 'max:1000']]);

        return $this->respond(
            $this->service->decide($verification, $request->user(), 'revision', $data['admin_note']),
            'Pengajuan dikembalikan untuk diperbaiki penjual.'
        );
    }

    private function respond(SellerVerification $verification, string $message): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'verification' => new SellerVerificationResource($verification->load(['sellerProfile.user', 'reviewer'])),
        ]);
    }
}
