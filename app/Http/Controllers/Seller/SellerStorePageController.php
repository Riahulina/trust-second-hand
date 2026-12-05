<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SellerStorePageController extends Controller
{
    private function sellerProfile(): SellerProfile
    {
        abort_unless(auth()->user()->role === 'seller', 403);

        return auth()->user()->sellerProfile
            ?? abort(404, 'Profil toko tidak ditemukan.');
    }

    public function edit()
    {
        $profile = $this->sellerProfile();

        $latestVerification = $profile->verifications()
            ->latest('id')
            ->first();

        return view('seller.profile.profil-toko', compact(
            'profile',
            'latestVerification'
        ));
    }

    public function update(Request $request)
    {
        $profile = $this->sellerProfile();

        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:255'],
            'store_description' => ['nullable', 'string'],
            'store_phone' => ['nullable', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', \Illuminate\Validation\Rule::in(array_keys(config('provinces')))],
            'store_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'store_name.required' => 'Nama toko wajib diisi.',
            'city.required' => 'Kota asal pengiriman wajib diisi.',
            'province.required' => 'Provinsi asal pengiriman wajib dipilih.',
            'store_logo.image' => 'File logo harus berupa gambar.',
            'store_logo.mimes' => 'Logo harus berformat JPG, JPEG, PNG, atau WEBP.',
            'store_logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        $slug = Str::slug($validated['store_name']);

        $slugExists = SellerProfile::where('store_slug', $slug)
            ->where('id', '!=', $profile->id)
            ->exists();

        if ($slugExists) {
            $slug .= '-' . $profile->id;
        }

        $data = [
            'store_name' => $validated['store_name'],
            'store_slug' => $slug,
            'store_description' => $validated['store_description'] ?? null,
            'store_phone' => $validated['store_phone'] ?? null,
            'city' => $validated['city'],
            'province' => $validated['province'],
        ];

        if ($request->hasFile('store_logo')) {
            $newLogo = $request->file('store_logo')
                ->store('seller-logos', 'public');

            if ($profile->store_logo) {
                Storage::disk('public')->delete($profile->store_logo);
            }

            $data['store_logo'] = $newLogo;
        }

        $profile->update($data);

        return redirect()
            ->route('seller.profile.edit')
            ->with('success', 'Profil toko berhasil diperbarui.');
    }

    public function activate()
    {
        $profile = $this->sellerProfile();

        $latestVerification = $profile->verifications()
            ->latest('id')
            ->first();

        if (! $latestVerification || $latestVerification->status !== 'approved') {
            return back()->with(
                'error',
                'Toko belum dapat diaktifkan. Verifikasi identitas harus disetujui admin terlebih dahulu.'
            );
        }

        $profile->update(['is_store_active' => true]);

        return back()->with('success', 'Toko berhasil diaktifkan.');
    }

    public function deactivate()
    {
        $profile = $this->sellerProfile();

        $profile->update(['is_store_active' => false]);

        return back()->with('success', 'Toko berhasil dinonaktifkan.');
    }
}