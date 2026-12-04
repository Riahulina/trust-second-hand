<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\GoogleAuthenticatorService;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class AdminGoogleAuthenticatorController extends Controller
{
    private function pendingAdmin(Request $request): ?User
    {
        $adminId = $request->session()->get('pending_admin_id');

        $faceVerified = $request->session()->get('admin_face_verified');
        $verifiedAdminId = $request->session()->get(
            'admin_face_verified_admin_id'
        );
        $expiresAt = $request->session()->get('admin_auth_expires_at');

        if (
            !$adminId ||
            !$faceVerified ||
            (int) $verifiedAdminId !== (int) $adminId ||
            !$expiresAt ||
            now()->timestamp > (int) $expiresAt
        ) {
            $this->clearPendingSession($request);

            return null;
        }

        $admin = User::query()
            ->whereKey($adminId)
            ->where('role', User::ROLE_ADMIN)
            ->where('is_active', true)
            ->first();

        if (!$admin) {
            $this->clearPendingSession($request);

            return null;
        }

        return $admin;
    }

    private function clearPendingSession(Request $request): void
    {
        $request->session()->forget([
            'pending_admin_id',
            'pending_admin_remember',
            'admin_face_verified',
            'admin_face_verified_admin_id',
            'admin_auth_expires_at',
            'pending_google2fa_secret',
        ]);
    }

    private function limiterKey(Request $request, User $admin): string
    {
        return 'admin-google2fa:'
            . $admin->id
            . ':'
            . $request->ip();
    }

    private function tooManyAttempts(
        Request $request,
        User $admin
    ): bool {
        return RateLimiter::tooManyAttempts(
            $this->limiterKey($request, $admin),
            5
        );
    }

    private function recordFailedAttempt(
        Request $request,
        User $admin
    ): void {
        RateLimiter::hit(
            $this->limiterKey($request, $admin),
            60
        );
    }

    private function completeLogin(
        Request $request,
        User $admin
    ): RedirectResponse {
        $remember = (bool) $request->session()->get(
            'pending_admin_remember',
            false
        );

        Auth::login($admin, $remember);

        $request->session()->regenerate();

        $this->clearPendingSession($request);

        $request->session()->put(
            'admin_otp_verified_user_id',
            $admin->id
        );

        RateLimiter::clear($this->limiterKey($request, $admin));

        return redirect()->route('admin.dashboard');
    }

    public function setup(
        Request $request,
        GoogleAuthenticatorService $authenticator
    ): View|RedirectResponse {
        $admin = $this->pendingAdmin($request);

        if (!$admin) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Silakan login dan lakukan verifikasi wajah kembali.',
                ]);
        }

        if (
            $admin->google2fa_secret &&
            $admin->google2fa_enabled_at
        ) {
            return redirect()->route('admin.otp.challenge');
        }

        $secret = $request->session()->get(
            'pending_google2fa_secret'
        );

        if (!$secret) {
            $secret = $authenticator->generateSecret();

            $request->session()->put(
                'pending_google2fa_secret',
                $secret
            );
        }

        $uri = $authenticator->getProvisioningUri(
            $secret,
            $admin->name ?: 'Admin ' . $admin->id
        );

        $qrCode = new QrCode(
            data: $uri,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            foregroundColor: new Color(0, 0, 0),
            backgroundColor: new Color(255, 255, 255)
        );

        $writer = new SvgWriter();
        $result = $writer->write($qrCode);

        $qrCodeData = 'data:image/svg+xml;base64,'
            . base64_encode($result->getString());

        return view('auth.admin-google2fa-setup', [
            'admin' => $admin,
            'qrCode' => $qrCodeData,
        ]);
    }

    public function confirmSetup(
        Request $request,
        GoogleAuthenticatorService $authenticator
    ): RedirectResponse {
        $admin = $this->pendingAdmin($request);

        if (!$admin) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Silakan login dan lakukan verifikasi wajah kembali.',
                ]);
        }

        if (
            $admin->google2fa_secret &&
            $admin->google2fa_enabled_at
        ) {
            return redirect()->route('admin.otp.challenge');
        }

        $request->validate([
            'code' => [
                'required',
                'regex:/^[0-9]{6}$/',
            ],
        ], [
            'code.required' => 'Kode OTP wajib diisi.',
            'code.regex' => 'Kode OTP harus terdiri dari 6 angka.',
        ]);

        if ($this->tooManyAttempts($request, $admin)) {
            return back()->withErrors([
                'code' => 'Terlalu banyak percobaan. Silakan coba lagi setelah '
                    . RateLimiter::availableIn(
                        $this->limiterKey($request, $admin)
                    )
                    . ' detik.',
            ]);
        }

        $secret = $request->session()->get(
            'pending_google2fa_secret'
        );

        if (!$secret) {
            return redirect()->route('admin.otp.setup');
        }

        $counter = $authenticator->findMatchingCounter(
            $secret,
            $request->input('code')
        );

        if ($counter === null) {
            $this->recordFailedAttempt($request, $admin);

            return back()->withErrors([
                'code' => 'Kode OTP tidak sesuai. Periksa Google Authenticator.',
            ]);
        }

        $admin->google2fa_secret = $secret;
        $admin->google2fa_enabled_at = now();
        $admin->google2fa_last_used_counter = $counter;
        $admin->save();

        return $this->completeLogin($request, $admin);
    }

    public function challenge(Request $request): View|RedirectResponse
    {
        $admin = $this->pendingAdmin($request);

        if (!$admin) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Silakan login dan lakukan verifikasi wajah kembali.',
                ]);
        }

        if (
            !$admin->google2fa_secret ||
            !$admin->google2fa_enabled_at
        ) {
            return redirect()->route('admin.otp.setup');
        }

        return view('auth.admin-google2fa-challenge', [
            'admin' => $admin,
        ]);
    }

    public function verify(
        Request $request,
        GoogleAuthenticatorService $authenticator
    ): RedirectResponse {
        $admin = $this->pendingAdmin($request);

        if (!$admin) {
            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Silakan login dan lakukan verifikasi wajah kembali.',
                ]);
        }

        if (
            !$admin->google2fa_secret ||
            !$admin->google2fa_enabled_at
        ) {
            return redirect()->route('admin.otp.setup');
        }

        $request->validate([
            'code' => [
                'required',
                'regex:/^[0-9]{6}$/',
            ],
        ], [
            'code.required' => 'Kode OTP wajib diisi.',
            'code.regex' => 'Kode OTP harus terdiri dari 6 angka.',
        ]);

        if ($this->tooManyAttempts($request, $admin)) {
            return back()->withErrors([
                'code' => 'Terlalu banyak percobaan. Silakan coba lagi setelah '
                    . RateLimiter::availableIn(
                        $this->limiterKey($request, $admin)
                    )
                    . ' detik.',
            ]);
        }

        $counter = $authenticator->findMatchingCounter(
            $admin->google2fa_secret,
            $request->input('code')
        );

        $lastUsedCounter = $admin->google2fa_last_used_counter;

        if (
            $counter === null ||
            (
                $lastUsedCounter !== null &&
                $counter <= (int) $lastUsedCounter
            )
        ) {
            $this->recordFailedAttempt($request, $admin);

            return back()->withErrors([
                'code' => 'Kode OTP tidak valid atau sudah pernah digunakan.',
            ]);
        }

        $admin->google2fa_last_used_counter = $counter;
        $admin->save();

        return $this->completeLogin($request, $admin);
    }
}