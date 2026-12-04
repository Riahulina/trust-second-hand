<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\SellerProfile;
use App\Models\SellerVerification;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SellerVerificationService
{
    /**
     * Penjual mengajukan verifikasi (atau mengajukan ulang setelah ditolak / perlu revisi).
     * Setiap pengajuan disimpan sebagai baris baru supaya riwayatnya tetap ada.
     */
    public function submit(SellerProfile $profile, array $data, array $files): SellerVerification
    {
        $latest = $profile->verifications()->latest('id')->first();

        if ($latest && in_array($latest->status, ['pending', 'approved'], true)) {
            throw ValidationException::withMessages([
                'verification' => [
                    $latest->status === 'pending'
                        ? 'Pengajuan Anda sedang diperiksa admin.'
                        : 'Akun penjual Anda sudah terverifikasi.',
                ],
            ]);
        }

        // dokumen identitas disimpan di disk PRIVATE (tidak bisa diakses lewat URL publik)
        $dir = "seller-verifications/{$profile->id}";
        $paths = [];

        try {
            $paths['id_card_path'] = $files['id_card']->store($dir, 'local');
            $paths['selfie_path'] = ! empty($files['selfie']) ? $files['selfie']->store($dir, 'local') : null;
            $paths['extra_document_path'] = ! empty($files['extra_document']) ? $files['extra_document']->store($dir, 'local') : null;

            return SellerVerification::create([
                'seller_profile_id' => $profile->id,
                'full_name' => $data['full_name'],
                'identity_number' => $data['identity_number'],
                'status' => 'pending',
                'submitted_at' => now(),
            ] + $paths);
        } catch (\Throwable $e) {
            // kalau gagal menyimpan ke database, hapus file yang sudah terlanjur diunggah
            Storage::disk('local')->delete(array_filter($paths));
            throw $e;
        }
    }

    /**
     * Admin memutuskan pengajuan: approved, rejected, atau revision.
     */
    public function decide(SellerVerification $verification, User $admin, string $status, ?string $note = null): SellerVerification
    {
        return DB::transaction(function () use ($verification, $admin, $status, $note) {
            // lockForUpdate: mencegah dua admin memutuskan pengajuan yang sama bersamaan
            $v = SellerVerification::lockForUpdate()->findOrFail($verification->id);

            if ($v->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => ['Pengajuan ini sudah diputuskan sebelumnya.'],
                ]);
            }

            $v->update([
                'status' => $status,
                'admin_note' => $note,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            ActivityLog::create([
                'user_id' => $admin->id,
                'action' => "seller_verification.{$status}",
                'subject_type' => SellerVerification::class,
                'subject_id' => $v->id,
                'description' => "Admin {$admin->name} memutuskan verifikasi #{$v->id} menjadi {$status}.",
                'properties' => ['status' => $status, 'note' => $note],
                'ip_address' => request()->ip(),
                'user_agent' => substr((string) request()->userAgent(), 0, 255),
            ]);

            return $v;
        });
    }
}
