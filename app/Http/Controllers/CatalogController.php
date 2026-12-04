<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class CatalogController extends Controller
{
    // Endpoint daftar kategori
    public function categories(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Endpoint kategori belum diimplementasikan.',
        ], 501);
    }

    // Endpoint daftar produk
    public function products(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Endpoint produk belum diimplementasikan.',
        ], 501);
    }

    // Endpoint detail produk
    public function show(string $slug): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Endpoint detail produk belum diimplementasikan.',
        ], 501);
    }
}
