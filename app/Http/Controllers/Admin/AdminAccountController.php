<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminFaceProfile;
use App\Models\MarketplaceBankAccount;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class AdminAccountController extends Controller
{
    public function edit(Request $request): View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        return view('admin.account.pengaturan-akun', [
            'user' => $request->user(),
            'bankAccounts' => MarketplaceBankAccount::query()
                ->orderByDesc('is_active')
                ->orderBy('bank_name')
                ->get(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        return redirect()
            ->route('admin.account.edit')
            ->with('profile-status', 'Informasi profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'confirmed',
                Password::defaults(),
            ],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('admin.account.edit')
            ->with('password-status', 'Password berhasil diperbarui.');
    }

    public function storeBankAccount(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $data = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50'],
            'account_holder' => ['required', 'string', 'max:150'],
            'branch_name' => ['nullable', 'string', 'max:100'],
        ], [
            'bank_name.required' => 'Nama bank wajib diisi.',
            'account_number.required' => 'Nomor rekening wajib diisi.',
            'account_holder.required' => 'Nama pemilik rekening wajib diisi.',
        ]);

        MarketplaceBankAccount::create([
            ...$data,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.account.edit')
            ->with('bank-account-status', 'Rekening marketplace berhasil ditambahkan.');
    }

    public function updateBankAccount(
        Request $request,
        int $id
    ): RedirectResponse {
        abort_unless($request->user()?->isAdmin(), 403);

        $account = MarketplaceBankAccount::findOrFail($id);

        $data = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50'],
            'account_holder' => ['required', 'string', 'max:150'],
            'branch_name' => ['nullable', 'string', 'max:100'],
        ]);

        $account->update($data);

        return redirect()
            ->route('admin.account.edit')
            ->with('bank-account-status', 'Informasi rekening marketplace berhasil diperbarui.');
    }

    public function toggleBankAccount(
        Request $request,
        int $id
    ): RedirectResponse {
        abort_unless($request->user()?->isAdmin(), 403);

        $account = MarketplaceBankAccount::findOrFail($id);

        $account->update([
            'is_active' => ! $account->is_active,
        ]);

        $message = $account->is_active
            ? 'Rekening berhasil diaktifkan dan dapat dipilih pembeli.'
            : 'Rekening berhasil dinonaktifkan dan tidak ditampilkan kepada pembeli.';

        return redirect()
            ->route('admin.account.edit')
            ->with('bank-account-status', $message);
    }

    /**
     * Reset wajah admin dan arahkan ke pendaftaran ulang.
     */
    public function resetFace(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $user = $request->user();

        // Hapus encoding wajah admin yang sedang login saja.
        AdminFaceProfile::where('user_id', $user->id)->delete();

        // Reset sesi face recognition Flask jika tersedia.
        try {
            Http::timeout(3)
                ->post('http://127.0.0.1:5000/admin/reset');
        } catch (\Throwable $e) {
            report($e);
        }

        // Logout dari sesi admin saat ini.
        Auth::logout();

        // Siapkan sesi pendaftaran ulang wajah.
        $request->session()->put('pending_admin_id', $user->id);
        $request->session()->put('pending_admin_remember', false);

        // Regenerasi ID sesi tanpa menghapus data pending.
        $request->session()->regenerate();

        // Redirect ke halaman enrollment wajah.
        return redirect()->route('admin.face.enrollment');
    }
}
