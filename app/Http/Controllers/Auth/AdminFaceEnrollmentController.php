<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AdminFaceProfile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AdminFaceEnrollmentController extends Controller
{
    /**
     * Mengambil admin yang sedang mendaftarkan wajah.
     *
     * Login pertama: menggunakan pending_admin_id.
     * Daftar ulang: menggunakan admin yang sudah login.
     */
    private function pendingAdmin(): User
    {
        $adminId = session('pending_admin_id');

        if (!$adminId && Auth::check() && Auth::user()->role === 'admin') {
            $adminId = Auth::id();
        }

        abort_unless($adminId, 403, 'Sesi pendaftaran wajah tidak valid.');

        return User::where('id', $adminId)
            ->where('role', 'admin')
            ->where('is_active', true)
            ->firstOrFail();
    }

    private function faceServiceUrl(string $path): string
    {
        return rtrim(config('services.face.url', 'http://127.0.0.1:5000'), '/')
            . $path;
    }

    public function show()
    {
        $admin = $this->pendingAdmin();

        return view('auth.admin-face-enrollment', compact('admin'));
    }

    public function store(Request $request): JsonResponse
    {
        $this->pendingAdmin();

        return response()->json([
            'success' => false,
            'message' => 'Pendaftaran tanpa verifikasi gerakan sudah tidak digunakan. Muat ulang halaman pendaftaran.',
        ], 410);
    }

    public function detect(Request $request): JsonResponse
    {
        $admin = $this->pendingAdmin();

        $content = $request->getContent();

        if (!$content) {
            return response()->json([
                'state' => 'denied',
                'message' => 'Gambar kamera belum diterima.',
            ], 422);
        }

        $url = $this->faceServiceUrl('/admin/enroll/detect')
            . ($request->boolean('restart') ? '?restart=1' : '');

        try {
            $response = Http::timeout(15)
                ->withBody($content, 'application/octet-stream')
                ->post($url);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'state' => 'denied',
                'message' => 'Layanan pendaftaran wajah tidak dapat dihubungi. Pastikan server Flask berjalan.',
            ], 503);
        }

        $data = $response->json();

        if (!is_array($data)) {
            return response()->json([
                'state' => 'denied',
                'message' => 'Respons layanan wajah tidak valid.',
            ], 502);
        }

        if (!$response->successful()) {
            return response()->json($data, $response->status());
        }

        if (($data['state'] ?? null) === 'granted') {
            $encoding = $data['encoding'] ?? null;

            // Encoding tidak pernah dikirim ke browser.
            unset($data['encoding']);

            if (!is_array($encoding) || count($encoding) !== 128) {
                return response()->json([
                    'state' => 'denied',
                    'message' => 'Data wajah yang diterima tidak valid. Silakan ulangi pendaftaran.',
                ], 422);
            }

            AdminFaceProfile::updateOrCreate(
                ['user_id' => $admin->id],
                [
                    'face_encoding' => json_encode($encoding),
                    'enrolled_at' => now(),
                ]
            );

            // Daftar ulang ketika admin sudah login:
            // pertahankan sesi dan status OTP yang sudah terverifikasi.
            if (Auth::check() && Auth::id() === $admin->id) {
                $data['redirect'] = route('admin.dashboard');

                return response()->json($data);
            }

            // Pendaftaran wajah pertama kali:
            // jangan login sebelum OTP berhasil.
            $request->session()->put([
                'admin_face_verified' => true,
                'admin_face_verified_admin_id' => $admin->id,
                'admin_auth_expires_at' => now()->addMinutes(10)->timestamp,
            ]);

            if (
                $admin->google2fa_secret &&
                $admin->google2fa_enabled_at
            ) {
                $data['redirect'] = route('admin.otp.challenge');
            } else {
                $data['redirect'] = route('admin.otp.setup');
            }
        } else {
            unset($data['encoding']);
        }

        return response()->json($data);
    }
}