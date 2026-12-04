<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminOtpVerified
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        if (!$user || !$user->isAdmin()) {
            abort(403, 'Akses hanya untuk administrator.');
        }

        $verifiedAdminId = $request->session()->get(
            'admin_otp_verified_user_id'
        );

        if ((int) $verifiedAdminId !== (int) $user->id) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Silakan login dan selesaikan verifikasi Google Authenticator.',
                ]);
        }

        return $next($request);
    }
}
