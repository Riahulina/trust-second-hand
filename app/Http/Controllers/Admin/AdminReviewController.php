<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReviewResource;
use App\Models\Review;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminReviewController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ReviewResource::collection(Review::with(['buyer', 'sellerProfile'])->latest('id')->paginate(15));
    }

    /** Menghapus ulasan yang melanggar aturan; rating toko dihitung ulang otomatis. */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $review = Review::findOrFail($id);

        ActivityLogger::log($request->user(), 'review.deleted', $review, "Admin menghapus ulasan #{$review->id}.", [
            'rating' => $review->rating,
            'comment' => $review->comment,
        ]);

        $review->delete();

        return response()->json(['message' => 'Ulasan dihapus.']);
    }
}
