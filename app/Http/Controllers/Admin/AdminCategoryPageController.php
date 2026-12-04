<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCategoryPageController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAdmin(), 403);
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        $categories = Category::with('parent')
            ->withCount(['products', 'children'])
            ->orderBy('parent_id')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $parentCategories = Category::orderBy('name')->get();

        $stats = [
            'total' => Category::count(),
            'active' => Category::where('is_active', true)->count(),
            'inactive' => Category::where('is_active', false)->count(),
            'products' => \App\Models\Product::count(),
        ];

        return view(
            'admin.categories.daftar-kategori',
            compact('categories', 'parentCategories', 'stats')
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $data['slug'] = $this->makeUniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        Category::create($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(
        Request $request,
        Category $category
    ): RedirectResponse {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'parent_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $parentId = $data['parent_id'] ?? null;

        if ($this->wouldCreateCycle($category, $parentId)) {
            return back()
                ->withInput()
                ->withErrors([
                    'parent_id' => 'Kategori tidak dapat dijadikan induk dari dirinya sendiri atau turunannya.',
                ]);
        }

        $data['slug'] = $this->makeUniqueSlug(
            $data['name'],
            $category->id
        );

        $data['is_active'] = $request->boolean('is_active');

        $category->update($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function toggle(
        Request $request,
        Category $category
    ): RedirectResponse {
        $this->authorizeAdmin($request);

        $category->update([
            'is_active' => ! $category->is_active,
        ]);

        return back()->with(
            'success',
            'Status kategori berhasil diperbarui.'
        );
    }

    public function destroy(
        Request $request,
        Category $category
    ): RedirectResponse {
        $this->authorizeAdmin($request);

        if (
            $category->products()->exists() ||
            $category->children()->exists()
        ) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena masih memiliki produk atau subkategori.'
            );
        }

        $category->delete();

        return back()->with(
            'success',
            'Kategori berhasil dihapus.'
        );
    }

    private function makeUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $base = Str::slug($name);

        if ($base === '') {
            $base = 'kategori';
        }

        $slug = $base;
        $counter = 2;

        while (
            Category::where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function wouldCreateCycle(
        Category $category,
        ?int $parentId
    ): bool {
        while ($parentId !== null) {
            if ($parentId === $category->id) {
                return true;
            }

            $parent = Category::find($parentId);

            if (! $parent) {
                return false;
            }

            $parentId = $parent->parent_id;
        }

        return false;
    }
}