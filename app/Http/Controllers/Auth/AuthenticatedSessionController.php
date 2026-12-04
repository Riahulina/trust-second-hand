<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $admin = $request->authenticateAdmin();

        if ($admin) {
            // Hapus seluruh status verifikasi admin dari sesi sebelumnya.
            $request->session()->forget([
                'pending_admin_id',
                'pending_admin_remember',
                'admin_face_verified',
                'admin_face_verified_admin_id',
                'admin_auth_expires_at',
                'admin_otp_verified_user_id',
                'pending_google2fa_secret',
            ]);

            $request->session()->regenerate();

            $request->session()->put('pending_admin_id', $admin->id);

            $request->session()->put(
                'pending_admin_remember',
                $request->boolean('remember')
            );

            if ($admin->adminFaceProfile()->exists()) {
                return redirect()->route('admin.face.show');
            }

            return redirect()->route('admin.face.enrollment');
        }

        // Alur login pembeli dan penjual tetap seperti sebelumnya.
        $request->authenticate();
        $request->session()->regenerate();

        $user = $request->user();

        if ($user->isBuyer()) {
            return redirect()->route('buyer.home');
        }

        if ($user->isSeller()) {
            return redirect()->route('dashboard');
        }

        abort(403, 'Role pengguna tidak dikenali.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}