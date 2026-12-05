<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SellerProfile;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RoleRegistrationController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function createBuyer(): View
    {
        return view('auth.register-pembeli');
    }

    public function createSeller(): View
    {
        return view('auth.register-penjual');
    }

    public function storeBuyer(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_BUYER,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('buyer.home');
    }

    public function storeSeller(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'store_name' => ['required', 'string', 'max:255'],
            'store_description' => ['nullable', 'string', 'max:1000'],
            'store_phone' => ['nullable', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', \Illuminate\Validation\Rule::in(array_keys(config('provinces')))],
        ], [
            'city.required' => 'Kota asal pengiriman wajib diisi.',
            'province.required' => 'Provinsi asal pengiriman wajib dipilih.',
            'province.in' => 'Provinsi tidak dikenal. Pilih provinsi dari daftar.',
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => User::ROLE_SELLER,
            ]);

            SellerProfile::create([
                'user_id' => $user->id,
                'store_name' => $data['store_name'],
                'store_slug' => Str::slug($data['store_name']) . '-' . $user->id,
                'store_description' => $data['store_description'] ?? null,
                'store_phone' => $data['store_phone'] ?? null,
                'city' => $data['city'],
                'province' => $data['province'],
                'is_store_active' => false,
            ]);

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}