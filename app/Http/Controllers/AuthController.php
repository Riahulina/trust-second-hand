<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Cart;
use App\Models\SellerProfile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Registrasi akun baru (hanya role buyer atau seller).
     * Admin tidak bisa mendaftar lewat sini, dibuat lewat seeder.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();

        // DB::transaction: kalau salah satu langkah gagal, semua dibatalkan
        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'], // otomatis di-hash oleh casts() di Model User
                'phone' => $data['phone'] ?? null,
                'role' => $data['role'],
            ]);

            if ($user->isSeller()) {
                // toko belum aktif sampai admin menyetujui verifikasi (langkah 6)
                SellerProfile::create([
                    'user_id' => $user->id,
                    'store_name' => $data['store_name'],
                    'store_slug' => $this->uniqueSlug($data['store_name']),
                    'city' => $data['city'] ?? null,
                    'province' => $data['province'] ?? null,
                ]);
            } else {
                Cart::create(['user_id' => $user->id]);
            }

            return $user;
        });

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi berhasil.',
            'user' => $user->load('sellerProfile'),
            'token' => $token,
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        if (! $user->is_active) {
            return response()->json([
                'message' => 'Akun Anda dinonaktifkan. Hubungi admin.',
            ], 403);
        }

        if ($user->isAdmin()) {
            return response()->json([
                'message' => 'Login admin harus melalui halaman web untuk menyelesaikan verifikasi wajah dan Google Authenticator.',
            ], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'user' => $user->load('sellerProfile'),
            'token' => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        // hapus token yang sedang dipakai saja
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil.']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user()->load('sellerProfile'),
        ]);
    }

    /** Membuat slug toko yang unik: toko-uji, toko-uji-2, toko-uji-3, dst. */
    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'toko';
        $slug = $base;
        $i = 2;

        while (SellerProfile::where('store_slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
