<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminApiOtpVerified
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = $request->user();

        if (!$user || !$user->isAdmin()) {
            return response()->json([
                'message' => 'Akses hanya untuk administrator.',
            ], 403);
        }

        $verifiedAdminId = null;

        if ($request->hasSession()) {
            $verifiedAdminId = $request->session()->get(
                'admin_otp_verified_user_id'
            );
        }

        if ((int) $verifiedAdminId !== (int) $user->id) {
            return response()->json([
                'message' => 'Verifikasi Google Authenticator diperlukan.',
            ], 403);
        }

        return $next($request);
    }
}