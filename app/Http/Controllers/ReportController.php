<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReportResource;
use App\Models\Product;
use App\Models\Report;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Laporan dari pengguna (pembeli/penjual) tentang pengguna atau produk lain. */
class ReportController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'reported_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'reason' => ['required', Rule::in(['fraud', 'fake_item', 'not_as_described', 'prohibited_item', 'harassment', 'other'])],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'reason.required' => 'Alasan laporan wajib dipilih.',
            'reason.in' => 'Alasan harus salah satu dari: fraud, fake_item, not_as_described, prohibited_item, harassment, other.',
            'description.required' => 'Jelaskan masalah yang Anda laporkan.',
            'description.min' => 'Penjelasan minimal 10 karakter.',
        ]);

        $user = $request->user();
        $reportedUserId = $data['reported_user_id'] ?? null;
        $productId = $data['product_id'] ?? null;

        if (! $reportedUserId && ! $productId) {
            throw ValidationException::withMessages(['target' => ['Pilih pengguna atau produk yang dilaporkan.']]);
        }

        // laporan produk otomatis mengarah ke pemilik tokonya
        if ($productId && ! $reportedUserId) {
            $reportedUserId = Product::with('sellerProfile')->find($productId)?->sellerProfile?->user_id;
        }

        if ($reportedUserId === $user->id) {
            throw ValidationException::withMessages(['target' => ['Anda tidak dapat melaporkan diri sendiri.']]);
        }

        $duplicate = Report::where('reporter_id', $user->id)
            ->where('reported_user_id', $reportedUserId)
            ->where('product_id', $productId)
            ->whereIn('status', ['pending', 'reviewed'])
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages(['target' => ['Laporan Anda untuk target ini masih diproses.']]);
        }

        $report = Report::create([
            'reporter_id' => $user->id,
            'reported_user_id' => $reportedUserId,
            'product_id' => $productId,
            'reason' => $data['reason'],
            'description' => $data['description'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Laporan terkirim. Admin akan memeriksanya.',
            'report' => new ReportResource($report->load(['reportedUser', 'product'])),
        ], 201);
    }

    public function mine(Request $request): AnonymousResourceCollection
    {
        return ReportResource::collection(
            Report::where('reporter_id', $request->user()->id)->with(['reportedUser', 'product'])->latest('id')->paginate(10)
        );
    }
}
