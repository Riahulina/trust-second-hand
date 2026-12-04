<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminProductPageController extends Controller
{
    /**
     * Menampilkan daftar produk.
     */
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $query = Product::query()
            ->with([
                'category',
                'sellerProfile.user',
                'primaryImage',
            ])
            ->withCount('transactionDetails');

        // Pencarian produk, toko, dan nama penjual.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhereHas('sellerProfile', function ($sellerQuery) use ($search) {
                        $sellerQuery->where('store_name', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($userQuery) use ($search) {
                                $userQuery->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%");
                            });
                    });
            });
        }

        // Filter status.
        $allowedStatuses = ['draft', 'active', 'inactive', 'banned'];

        if (in_array($request->status, $allowedStatuses, true)) {
            $query->where('status', $request->status);
        }

        // Filter kategori.
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        $statistics = [
            'total' => Product::count(),
            'draft' => Product::where('status', 'draft')->count(),
            'active' => Product::where('status', 'active')->count(),
            'inactive' => Product::where('status', 'inactive')->count(),
            'banned' => Product::where('status', 'banned')->count(),
        ];

        $categories = Category::orderBy('name')->get();

        return view('admin.products.daftar-produk', compact(
            'products',
            'statistics',
            'categories'
        ));
    }

    /**
     * Menampilkan detail produk.
     */
    public function show(Request $request, Product $product): View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $product->load([
            'category',
            'sellerProfile.user',
            'images',
            'primaryImage',
            'transactionDetails',
        ]);

        $statistics = [
            'total' => Product::count(),
            'draft' => Product::where('status', 'draft')->count(),
            'active' => Product::where('status', 'active')->count(),
            'inactive' => Product::where('status', 'inactive')->count(),
            'banned' => Product::where('status', 'banned')->count(),
        ];

        $categories = Category::orderBy('name')->get();

        return view('admin.products.detail-produk', compact(
            'product',
            'statistics',
            'categories'
        ));
    }

    /**
     * Mengubah status produk oleh admin.
     */
    public function updateStatus(Request $request, Product $product): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:draft,active,inactive,banned'],
        ]);

        $product->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->back()
            ->with('success', 'Status produk berhasil diperbarui.');
    }
}
