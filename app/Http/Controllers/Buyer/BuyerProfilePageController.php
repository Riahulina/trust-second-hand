<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BuyerProfilePageController extends Controller
{
    public function edit(Request $request)
    {
        abort_unless($request->user()->isBuyer(), 403);

        return view('buyer.profile.profil-saya', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        abort_unless($request->user()->isBuyer(), 403);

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
            'phone' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'avatar.image' => 'File foto harus berupa gambar.',
            'avatar.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $emailChanged = $user->email !== $validated['email'];

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        if ($request->hasFile('avatar')) {
            $oldAvatar = $user->avatar;

            $user->avatar = $request->file('avatar')
                ->store('avatars', 'public');

            if ($oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }
        }

        $user->save();

        if ($emailChanged) {
            return redirect()
                ->route('verification.notice')
                ->with('status', 'Email berubah. Silakan verifikasi email baru.');
        }

        return redirect()
            ->route('buyer.profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}