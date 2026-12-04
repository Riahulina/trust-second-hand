<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReviewResource;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    /** Ulasan hanya untuk transaksi yang sah: selesai, milik pembeli, dan belum diulas. */
    public function store(Request $request, int $transactionId): JsonResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Rating wajib diisi (1 sampai 5).',
            'rating.min' => 'Rating minimal 1.',
            'rating.max' => 'Rating maksimal 5.',
        ]);

        $transaction = $request->user()->transactions()->findOrFail($transactionId);

        if ($transaction->status !== 'completed') {
            throw ValidationException::withMessages(['transaction' => ['Ulasan hanya bisa diberikan untuk transaksi yang sudah selesai.']]);
        }

        if ($transaction->review()->exists()) {
            throw ValidationException::withMessages(['transaction' => ['Transaksi ini sudah Anda ulas.']]);
        }

        $review = Review::create([
            'transaction_id' => $transaction->id,
            'buyer_id' => $request->user()->id,
            'seller_profile_id' => $transaction->seller_profile_id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        return response()->json([
            'message' => 'Terima kasih atas ulasan Anda.',
            'review' => new ReviewResource($review->load(['buyer', 'sellerProfile'])),
        ], 201);
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        return ReviewResource::collection(
            $request->user()->reviews()->with(['buyer', 'sellerProfile'])->latest('id')->paginate(10)
        );
    }
}
