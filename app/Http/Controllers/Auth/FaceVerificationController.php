<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class FaceVerificationController extends Controller
{
    private function pendingAdmin(Request $request): ?User
    {
        $adminId = $request->session()->get('pending_admin_id');

        if (!$adminId) {
            return null;
        }

        $admin = User::with('adminFaceProfile')->find($adminId);

        if (!$admin || !$admin->isAdmin() || !$admin->is_active) {
            $request->session()->forget([
                'pending_admin_id',
                'pending_admin_remember',
                'admin_face_verified',
                'admin_face_verified_admin_id',
                'admin_auth_expires_at',
            ]);

            return null;
        }

        return $admin;
    }

    public function show(Request $request): View|RedirectResponse
    {
        $admin = $this->pendingAdmin($request);

        if (!$admin) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Silakan login kembali.']);
        }

        if (!$admin->adminFaceProfile) {
            return redirect()->route('admin.face.enrollment');
        }

        return view('auth.admin-face-verification');
    }

    public function detect(Request $request): JsonResponse
    {
        $admin = $this->pendingAdmin($request);

        if (!$admin) {
            return response()->json([
                'error' => 'Sesi login tidak valid. Silakan login kembali.',
            ], 401);
        }

        if (!$admin->adminFaceProfile) {
            return response()->json([
                'error' => 'Profil wajah admin belum terdaftar.',
            ], 403);
        }

        if (empty($request->getContent())) {
            return response()->json([
                'error' => 'Gambar kamera tidak ditemukan.',
            ], 400);
        }

        try {
            $encoding = json_decode(
                $admin->adminFaceProfile->face_encoding,
                true
            );

            if (!is_array($encoding) || count($encoding) !== 128) {
                return response()->json([
                    'error' => 'Data wajah admin tidak valid.',
                ], 500);
            }

            $response = Http::timeout(15)
                ->withHeaders([
                    'X-Admin-Encoding' => json_encode($encoding),
                ])
                ->withBody(
                    $request->getContent(),
                    'application/octet-stream'
                )
                ->post('http://127.0.0.1:5000/admin/detect');

            if (!$response->successful()) {
                return response()->json([
                    'error' => 'Layanan verifikasi wajah gagal memproses gambar.',
                ], 502);
            }

            $result = json_decode(
                ltrim($response->body(), "\xEF\xBB\xBF \t\n\r\0\x0B"),
                true
            );

            if (!is_array($result)) {
                return response()->json([
                    'error' => 'Respons layanan verifikasi wajah tidak valid.',
                ], 502);
            }

            if (
                ($result['state'] ?? null) === 'granted' &&
                ($result['name'] ?? null) === 'admin'
            ) {
                $admin = User::find($admin->id);

                if (!$admin || !$admin->isAdmin() || !$admin->is_active) {
                    return response()->json([
                        'error' => 'Akun admin tidak aktif atau tidak valid.',
                    ], 403);
                }

                // Wajah sudah terverifikasi, tetapi admin belum login.
                $request->session()->put([
                    'admin_face_verified' => true,
                    'admin_face_verified_admin_id' => $admin->id,
                    'admin_auth_expires_at' => now()->addMinutes(10)->timestamp,
                ]);

                if (
                    $admin->google2fa_secret &&
                    $admin->google2fa_enabled_at
                ) {
                    $result['redirect'] = route('admin.otp.challenge');
                } else {
                    $result['redirect'] = route('admin.otp.setup');
                }
            }

            return response()->json($result);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'error' => 'Layanan verifikasi wajah tidak dapat dihubungi.',
            ], 503);
        }
    }

    public function cancel(Request $request): RedirectResponse
    {
        try {
            Http::timeout(5)->post(
                'http://127.0.0.1:5000/admin/reset'
            );
        } catch (\Throwable $e) {
            report($e);
        }

        $request->session()->forget([
            'pending_admin_id',
            'pending_admin_remember',
            'admin_face_verified',
            'admin_face_verified_admin_id',
            'admin_auth_expires_at',
        ]);

        return redirect()->route('login')
            ->with('status', 'Verifikasi wajah dibatalkan.');
    }
}
