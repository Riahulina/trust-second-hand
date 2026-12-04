@extends('layouts.seller')

@section('title', 'Edit Produk')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Lora:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    .tm-seller-page { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
    .tm-serif-title { font-family: 'Lora', Georgia, serif; }
</style>

<div class="tm-seller-page mx-auto max-w-5xl space-y-6">

    {{-- HEADER --}}
    <div class="rounded-2xl border border-rose-100 bg-gradient-to-r from-[#fff5f6] via-[#fff9fa] to-white p-6 shadow-xs">
        <a href="{{ route('seller.products.index') }}"
           class="inline-flex items-center gap-1.5 rounded-lg border border-rose-100 bg-white px-3 py-1.5 text-xs font-bold text-[#d92638] transition hover:bg-[#fff5f6]">
            <span>←</span>
            <span>Kembali ke Daftar Produk</span>
        </a>
        <h1 class="tm-serif-title mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Edit Produk</h1>
        <p class="mt-1 text-sm text-slate-500">Perbarui detail spesifikasi, harga, maupun foto produk yang kamu jual.</p>
    </div>

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50/90 p-4 text-sm text-rose-800">
            <p class="font-bold">Ada data yang perlu diperbaiki:</p>
            <ul class="mt-2 list-inside list-disc space-y-1 text-rose-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('seller.products.update', $product->id) }}" method="POST"
          enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- SECTION 1: INFORMASI PRODUK --}}
        <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-xs">
            <div class="flex items-center gap-3 border-b border-rose-50 pb-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#fff1f2] text-sm font-extrabold text-[#d92638]">1</span>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Informasi Produk</h2>
                    <p class="text-xs text-slate-400">Detail identitas dan kondisi barang bekas</p>
                </div>
            </div>

            <div class="mt-6 grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-bold text-slate-700">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                           class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Kategori</label>
                    <select name="category_id" required
                            class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $product->category_id) ==$category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Kondisi Barang</label>
                    <select name="item_condition" required
                            class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                        <option value="like_new" @selected(old('item_condition', $product->item_condition) === 'like_new')>Seperti Baru</option>
                        <option value="good" @selected(old('item_condition', $product->item_condition) === 'good')>Baik</option>
                        <option value="fair" @selected(old('item_condition', $product->item_condition) === 'fair')>Cukup</option>
                        <option value="needs_repair" @selected(old('item_condition', $product->item_condition) === 'needs_repair')>Perlu Perbaikan</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-bold text-slate-700">Deskripsi Produk</label>
                    <textarea name="description" rows="5" required
                              class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-bold text-slate-700">Catatan Kerusakan atau Kekurangan</label>
                    <textarea name="defect_notes" rows="3"
                              class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">{{ old('defect_notes', $product->defect_notes) }}</textarea>
                </div>
            </div>
        </div>

        {{-- SECTION 2: HARGA DAN PERSEDIAAN --}}
        <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-xs">
            <div class="flex items-center gap-3 border-b border-rose-50 pb-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#fff1f2] text-sm font-extrabold text-[#d92638]">2</span>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Harga dan Persediaan</h2>
                    <p class="text-xs text-slate-400">Pengaturan nominal jual, jumlah stok, dan estimasi berat ongkir</p>
                </div>
            </div>

            <div class="mt-6 grid gap-5 md:grid-cols-3">
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Harga (Rp)</label>
                    <input type="number" name="price" min="1" value="{{ old('price', $product->price) }}" required
                           class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm font-semibold text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Stok</label>
                    <input type="number" name="stock" min="1" value="{{ old('stock', $product->stock) }}" required
                           class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm font-semibold text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Berat (gram)</label>
                    <input type="number" name="weight_gram" min="1" value="{{ old('weight_gram', $product->weight_gram) }}" required
                           class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm font-semibold text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                </div>
            </div>
        </div>

        {{-- SECTION 3: FOTO PRODUK --}}
        <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-xs">
            <div class="flex items-center gap-3 border-b border-rose-50 pb-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#fff1f2] text-sm font-extrabold text-[#d92638]">3</span>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Foto Produk</h2>
                    <p class="text-xs text-slate-400">Foto yang sudah ada tetap tersimpan. Kamu bisa menambahkan foto baru (maksimal total 5 foto).</p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-5">
                @foreach($product->images as $image)
                    <label class="group cursor-pointer rounded-2xl border p-2.5 transition-all {{ $image->is_primary ? 'border-[#d92638] bg-[#fff5f6] shadow-xs' : 'border-rose-100 bg-white hover:border-rose-200' }}">
                        <img src="{{ asset('storage/' . $image->image_path) }}"
                             alt="Foto {{ $loop->iteration }}"
                             class="h-28 w-full rounded-xl object-cover">
                        <div class="mt-2.5 flex items-center gap-2">
                            <input type="radio" name="primary_image" value="{{ $image->id }}"
                                   class="accent-[#d92638]"
                                   @checked($image->is_primary)>
                            <span class="text-xs font-semibold {{ $image->is_primary ? 'text-[#d92638]' : 'text-slate-600' }}">
                                Foto utama
                            </span>
                        </div>
                    </label>
                @endforeach
            </div>

            <div class="mt-6">
                <label class="mb-2 block text-sm font-bold text-slate-700">Tambahkan Foto Baru</label>
                <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple
                       class="block w-full rounded-xl border border-dashed border-rose-200 bg-[#fff9fa] p-3.5 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#d92638] file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-[#b91c2c]">
                <p class="mt-1.5 text-xs text-slate-400">Format JPG, PNG, atau WEBP. Maksimal 2 MB per foto.</p>
            </div>
        </div>

        {{-- AKSI --}}
        <div class="flex flex-col-reverse justify-end gap-3 pt-2 sm:flex-row">
            <a href="{{ route('seller.products.index') }}"
               class="rounded-xl border border-rose-200 bg-white px-6 py-3 text-center text-sm font-bold text-slate-600 transition hover:bg-[#fff5f6] hover:text-[#d92638]">
                Batal
            </a>
            <button type="submit"
                    class="rounded-xl bg-gradient-to-r from-[#e11d48] to-[#be123c] px-7 py-3 text-sm font-bold text-white shadow-md shadow-rose-500/20 transition hover:from-[#be123c] hover:to-[#9f1239] active:scale-95">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection