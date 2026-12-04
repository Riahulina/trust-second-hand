<?php

namespace App\Http\Controllers\Concerns;

use App\Models\SellerProfile;
use Illuminate\Http\Request;

trait ResolvesSellerProfile
{
    protected function sellerProfile(Request $request): SellerProfile
    {
        return $request->user()->sellerProfile ?? abort(404, 'Profil toko tidak ditemukan.');
    }
}
