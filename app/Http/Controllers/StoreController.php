<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReviewResource;
use App\Models\Review;
use App\Models\SellerProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

/** Halaman toko publik (tanpa login). */
class StoreController extends Controller
{
    public function show(string $slug): JsonResponse
    {
        $profile = $this->activeStore($slug);

        return response()->json([
            'store' => [
                'name' => $profile->store_name,
                'slug' => $profile->store_slug,
                'description' => $profile->store_description,
                'logo' => $profile->store_logo ? Storage::disk('public')->url($profile->store_logo) : null,
                'city' => $profile->city,
                'rating_average' => (float) $profile->rating_average,
                'rating_count' => $profile->rating_count,
                'products_count' => $profile->products()->where('status', 'active')->where('stock', '>', 0)->count(),
                'joined_at' => $profile->created_at,
            ],
        ]);
    }

    public function reviews(string $slug): AnonymousResourceCollection
    {
        $profile = $this->activeStore($slug);

        return ReviewResource::collection(
            Review::where('seller_profile_id', $profile->id)->with('buyer')->latest('id')->paginate(10)
        );
    }

    private function activeStore(string $slug): SellerProfile
    {
        return SellerProfile::where('store_slug', $slug)->where('is_store_active', true)->firstOrFail();
    }
}
