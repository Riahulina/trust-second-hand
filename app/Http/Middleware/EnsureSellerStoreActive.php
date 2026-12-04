<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSellerStoreActive
{
    /**
     * Dipasang pada route yang hanya boleh diakses penjual
     * yang sudah terverifikasi DAN tokonya aktif (produk, pesanan, dst).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $profile = $request->user()?->sellerProfile;
        $latest = $profile?->verifications()->latest('id')->first();

        if (! $profile || $latest?->status !== 'approved' || ! $profile->is_store_active) {
            return response()->json([
                'message' => 'Toko belum aktif. Selesaikan verifikasi identitas dan aktifkan toko terlebih dahulu.',
            ], 403);
        }

        return $next($request);
    }
}
