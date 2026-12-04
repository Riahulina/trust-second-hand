<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SellerProductPageController extends Controller
{
    private function sellerProfile()
    {
        abort_unless(auth()->user()->role === 'seller', 403);

        return auth()->user()->sellerProfile
            ?? abort(404, 'Profil toko tidak ditemukan.');
    }

    public function index(Request $request)
    {
        $profile = $this->sellerProfile();

        $products = Product::with(['category', 'primaryImage'])
            ->where('seller_profile_id', $profile->id)
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            })
            ->when(
                in_array($request->status, ['draft', 'active', 'inactive', 'banned']),
                fn ($query) => $query->where('status', $request->status)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statistics = [
            'all' => Product::where('seller_profile_id', $profile->id)->count(),
            'draft' => Product::where('seller_profile_id', $profile->id)->where('status', 'draft')->count(),
            'active' => Product::where('seller_profile_id', $profile->id)->where('status', 'active')->count(),
            'inactive' => Product::where('seller_profile_id', $profile->id)->where('status', 'inactive')->count(),
            'banned' => Product::where('seller_profile_id', $profile->id)->where('status', 'banned')->count(),
        ];

        return view('seller.products.daftar-produk', compact(
            'products',
            'statistics'
        ));
    }

    public function create()
    {
        $this->sellerProfile();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('seller.products.tambah-produk', compact('categories'));
    }

    public function store(Request $request)
    {
        $profile = $this->sellerProfile();

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:1'],
            'item_condition' => ['required', 'in:like_new,good,fair,needs_repair'],
            'defect_notes' => ['nullable', 'string'],
            'weight_gram' => ['required', 'integer', 'min:1'],

            'images' => ['required', 'array', 'min:1', 'max:4'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'video' => ['nullable', 'file', 'mimes:mp4,mov,webm', 'max:20480'],

            'primary_image' => ['required', 'integer', 'min:0'],
        ]);

        if (!Category::where('id', $validated['category_id'])
            ->where('is_active', true)
            ->exists()) {
            return back()->withErrors([
                'category_id' => 'Kategori yang dipilih tidak aktif.',
            ])->withInput();
        }

        if ($validated['primary_image'] >= count($request->file('images', []))) {
            return back()->withErrors([
                'primary_image' => 'Pilihan foto utama tidak valid.',
            ])->withInput();
        }

        $slug = Str::slug($validated['name']);
        $baseSlug = $slug;
        $counter = 1;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        DB::transaction(function () use ($request, $profile, $validated, $slug) {
            $videoPath = $request->file('video')
                ? $request->file('video')->store('products/videos', 'public')
                : null;

            $product = $profile->products()->create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $slug,
                'description' => $validated['description'],
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'item_condition' => $validated['item_condition'],
                'defect_notes' => $validated['defect_notes'] ?? null,
                'weight_gram' => $validated['weight_gram'],
                'video_path' => $videoPath,
                'status' => 'draft',
            ]);

            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');

                $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => $index === (int) $validated['primary_image'],
                    'sort_order' => $index,
                ]);
            }
        });

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk berhasil ditambahkan dan menunggu pemeriksaan Admin.');
    }

    public function edit(int $id)
    {
        $profile = $this->sellerProfile();

        $product = Product::with('images')
            ->where('seller_profile_id', $profile->id)
            ->findOrFail($id);

        $categories = Category::where('is_active', true)
            ->orWhere('id', $product->category_id)
            ->orderBy('name')
            ->get();

        return view('seller.products.edit-produk', compact(
            'product',
            'categories'
        ));
    }

    public function update(Request $request, int $id)
    {
        $profile = $this->sellerProfile();

        $product = Product::where('seller_profile_id', $profile->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:1'],
            'item_condition' => ['required', 'in:like_new,good,fair,needs_repair'],
            'defect_notes' => ['nullable', 'string'],
            'weight_gram' => ['required', 'integer', 'min:1'],

            'images' => ['nullable', 'array', 'max:4'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'video' => ['nullable', 'file', 'mimes:mp4,mov,webm', 'max:20480'],

            'primary_image' => ['nullable', 'string'],
        ]);

        if (!Category::where('id', $validated['category_id'])
            ->where('is_active', true)
            ->exists()
            && (int) $validated['category_id'] !== (int) $product->category_id) {
            return back()->withErrors([
                'category_id' => 'Kategori yang dipilih tidak aktif.',
            ])->withInput();
        }

        $newImages = $request->file('images', []);
        $primaryChoice = $validated['primary_image'] ?? null;

        if ($product->images()->count() + count($newImages) > 4) {
            return back()->withErrors([
                'images' => 'Jumlah foto produk maksimal 4 gambar.',
            ])->withInput();
        }

        $existingImageIds = $product->images()
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        if (
            $primaryChoice !== null
            && !in_array($primaryChoice, $existingImageIds, true)
            && !preg_match('/^new_[0-3]$/', $primaryChoice)
        ) {
            return back()->withErrors([
                'primary_image' => 'Pilihan foto utama tidak valid.',
            ])->withInput();
        }

        if ($product->images()->count() === 0 && count($newImages) === 0) {
            return back()->withErrors([
                'images' => 'Produk harus memiliki minimal satu foto.',
            ])->withInput();
        }

        $slug = Str::slug($validated['name']);
        $baseSlug = $slug;
        $counter = 1;

        while (
            Product::where('slug', $slug)
                ->where('id', '!=', $product->id)
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $oldVideoPath = $product->video_path;

        DB::transaction(function () use (
            $request,
            $product,
            $validated,
            $slug,
            $newImages,
            $primaryChoice
        ) {
            $newVideoPath = $request->file('video')
                ? $request->file('video')->store('products/videos', 'public')
                : $product->video_path;

            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $slug,
                'description' => $validated['description'],
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'item_condition' => $validated['item_condition'],
                'defect_notes' => $validated['defect_notes'] ?? null,
                'weight_gram' => $validated['weight_gram'],
                'video_path' => $newVideoPath,
            ]);

            $newImageIds = [];

            foreach ($newImages as $index => $image) {
                $path = $image->store('products', 'public');

                $newRecord = $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => false,
                    'sort_order' => $product->images()->count(),
                ]);

                $newImageIds['new_' . $index] = $newRecord->id;
            }

            if ($primaryChoice !== null) {
                $primaryId = $newImageIds[$primaryChoice] ?? $primaryChoice;

                $product->images()->update(['is_primary' => false]);

                $product->images()
                    ->where('id', $primaryId)
                    ->update(['is_primary' => true]);
            }
        });

        if ($request->hasFile('video') && $oldVideoPath) {
            Storage::disk('public')->delete($oldVideoPath);
        }

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Informasi produk berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $profile = $this->sellerProfile();

        $product = Product::where('seller_profile_id', $profile->id)
            ->findOrFail($id);

        if ($product->transactionDetails()->exists()) {
            return back()->with('error', 'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        if ($product->video_path) {
            Storage::disk('public')->delete($product->video_path);
        }

        $product->delete();

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}