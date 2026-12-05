
@extends('layouts.seller')

@section('title', 'Tambah Produk')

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
        <h1 class="tm-serif-title mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Tambah Produk Baru</h1>
        <p class="mt-1 text-sm text-slate-500">Lengkapi informasi barang bekas berkualitas yang akan kamu jual.</p>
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

    <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data"
          class="space-y-6">
        @csrf

        {{-- SECTION 1: INFORMASI PRODUK --}}
        <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-xs">
            <div class="flex items-center gap-3 border-b border-rose-50 pb-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#fff1f2] text-sm font-extrabold text-[#d92638]">1</span>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Informasi Produk</h2>
                    <p class="text-xs text-slate-400">Masukkan informasi dasar produk secara lengkap dan jujur.</p>
                </div>
            </div>

            <div class="mt-6 grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-bold text-slate-700">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Contoh: Laptop Lenovo ThinkPad bekas"
                           class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Kategori</label>
                    <select name="category_id" required
                            class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Kondisi Barang</label>
                    <select name="item_condition" required
                            class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                        <option value="">Pilih kondisi</option>
                        <option value="like_new" @selected(old('item_condition') === 'like_new')>Seperti Baru</option>
                        <option value="good" @selected(old('item_condition') === 'good')>Baik</option>
                        <option value="fair" @selected(old('item_condition') === 'fair')>Cukup</option>
                        <option value="needs_repair" @selected(old('item_condition') === 'needs_repair')>Perlu Perbaikan</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-bold text-slate-700">Deskripsi Produk</label>
                    <textarea name="description" rows="5" required
                              placeholder="Jelaskan spesifikasi, fungsi, dan kondisi barang..."
                              class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">{{ old('description') }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-bold text-slate-700">Catatan Kerusakan atau Kekurangan</label>
                    <textarea name="defect_notes" rows="3"
                              placeholder="Tuliskan jika ada goresan, kerusakan, atau kekurangan. Kosongkan jika tidak ada."
                              class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">{{ old('defect_notes') }}</textarea>
                </div>
            </div>
        </div>

        {{-- SECTION 2: HARGA DAN PERSEDIAAN --}}
        <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-xs">
            <div class="flex items-center gap-3 border-b border-rose-50 pb-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#fff1f2] text-sm font-extrabold text-[#d92638]">2</span>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Harga dan Persediaan</h2>
                    <p class="text-xs text-slate-400">Tentukan harga jual, stok tersedia, dan berat paket.</p>
                </div>
            </div>

            <div class="mt-6 grid gap-5 md:grid-cols-3">
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Harga (Rp)</label>
                    <input type="number" name="price" min="1" value="{{ old('price') }}" required
                           placeholder="150000"
                           class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm font-semibold text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Stok</label>
                    <input type="number" name="stock" min="1" value="{{ old('stock', 1) }}" required
                           class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm font-semibold text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Berat (gram)</label>
                    <input type="number" name="weight_gram" min="1" value="{{ old('weight_gram', 1000) }}" required
                           class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm font-semibold text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                </div>
            </div>

            <div class="mt-5 rounded-xl border border-rose-200 bg-[#fff5f6] px-4 py-3">
                <p class="text-sm leading-relaxed text-slate-700">
                    <span class="font-bold text-[#be405b]">Informasi Komisi:</span>
                    Marketplace mendapatkan komisi sebesar 2% dari subtotal harga produk pada setiap transaksi yang berhasil selesai, dipotong saat dana masuk ke saldomu. Ongkir yang dibayar pembeli diteruskan ke kamu dan tidak dipotong komisi. Tidak ada biaya pencairan tambahan. Berat produk dipakai untuk menghitung ongkir.
                </p>
            </div>
        </div>

        {{-- SECTION 3: FOTO PRODUK --}}
        <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-xs">
            <div class="flex items-center gap-3 border-b border-rose-50 pb-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#fff1f2] text-sm font-extrabold text-[#d92638]">3</span>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Foto Produk</h2>
                    <p class="text-xs text-slate-400">Unggah 1 foto utama dan maksimal 3 foto pendukung.</p>
                </div>
            </div>

            <div class="mt-6">
                <label class="mb-2 block text-sm font-bold text-slate-700">Pilih Foto Produk</label>
                <input type="file" name="images[]" id="product-images"
                       accept="image/jpeg,image/png,image/webp"
                       multiple required
                       class="block w-full rounded-xl border border-dashed border-rose-200 bg-[#fff9fa] p-3.5 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#d92638] file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-[#b91c2c]">

                <p class="mt-2 text-xs text-slate-400">Format JPG, PNG, atau WEBP. Maksimal 2 MB per foto dan 4 foto secara keseluruhan.</p>
                <div id="image-preview" class="mt-4 grid grid-cols-2 gap-3.5 sm:grid-cols-4"></div>
                <p id="image-count" class="mt-3 text-xs font-semibold text-slate-500">Belum ada foto dipilih.</p>
            </div>

            <div class="mt-6">
                <label class="mb-2 block text-sm font-bold text-slate-700">Foto Utama</label>
                <select name="primary_image" id="primary-image" required
                        class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm font-medium text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                    <option value="0">Foto pertama</option>
                </select>
                <p class="mt-1.5 text-xs text-slate-400">Pilih foto tampak depan produk sebagai gambar utama yang tampil di katalog.</p>
            </div>
        </div>

        {{-- SECTION 4: VIDEO PRODUK --}}
        <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-xs">
            <div class="flex items-center gap-3 border-b border-rose-50 pb-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#fff1f2] text-sm font-extrabold text-[#d92638]">4</span>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Video Produk <span class="font-medium text-slate-400">(Opsional)</span></h2>
                    <p class="text-xs text-slate-400">Tambahkan video untuk memperlihatkan kondisi produk secara lebih detail.</p>
                </div>
            </div>

            <div class="mt-6">
                <label class="mb-2 block text-sm font-bold text-slate-700">Pilih Video Produk</label>
                <input type="file" name="video" id="product-video"
                       accept="video/mp4,video/quicktime,video/webm"
                       class="block w-full rounded-xl border border-dashed border-rose-200 bg-[#fff9fa] p-3.5 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#d92638] file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-[#b91c2c]">

                <p class="mt-2 text-xs text-slate-400">Format MP4, MOV, atau WEBM. Maksimal 20 MB. Video boleh dikosongkan.</p>

                <div id="video-preview-container" class="mt-4 hidden">
                    <video id="video-preview" controls playsinline
                           class="max-h-80 w-full rounded-xl border border-rose-100 bg-black"></video>
                    <p id="video-name" class="mt-2 text-xs font-medium text-slate-500"></p>
                </div>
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
                Simpan Produk
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const imageInput = document.getElementById('product-images');
    const imagePreview = document.getElementById('image-preview');
    const imageCount = document.getElementById('image-count');
    const primarySelect = document.getElementById('primary-image');

    const videoInput = document.getElementById('product-video');
    const videoContainer = document.getElementById('video-preview-container');
    const videoPreview = document.getElementById('video-preview');
    const videoName = document.getElementById('video-name');

    let imageObjectUrls = [];
    let videoObjectUrl = null;

    imageInput.addEventListener('change', function () {
        imageObjectUrls.forEach(url => URL.revokeObjectURL(url));
        imageObjectUrls = [];

        imagePreview.innerHTML = '';
        primarySelect.innerHTML = '';

        const files = Array.from(this.files || []);

        if (files.length > 4) {
            alert('Maksimal 4 foto produk.');
            this.value = '';
            imageCount.textContent = 'Belum ada foto dipilih.';
            primarySelect.innerHTML = '<option value="0">Foto pertama</option>';
            return;
        }

        files.forEach((file, index) => {
            const option = document.createElement('option');
            option.value = index;
            option.textContent = index === 0
                ? 'Foto ' + (index + 1) + ' - Foto Utama'
                : 'Foto ' + (index + 1) + ' - Pendukung';
            primarySelect.appendChild(option);

            const objectUrl = URL.createObjectURL(file);
            imageObjectUrls.push(objectUrl);

            const wrapper = document.createElement('div');
            wrapper.className = 'overflow-hidden rounded-2xl border border-rose-100 bg-[#fff9fa] p-2 shadow-2xs';

            const image = document.createElement('img');
            image.src = objectUrl;
            image.className = 'h-36 w-full rounded-xl object-contain bg-white';
            image.alt = 'Preview foto ' + (index + 1);

            const caption = document.createElement('p');
            caption.className = 'mt-2 text-center text-xs font-bold text-[#d92638]';
            caption.textContent = index === 0
                ? 'Foto ' + (index + 1) + ' - Utama'
                : 'Foto ' + (index + 1) + ' - Pendukung';

            wrapper.appendChild(image);
            wrapper.appendChild(caption);
            imagePreview.appendChild(wrapper);
        });

        imageCount.textContent = files.length + ' dari 4 foto dipilih.';
    });

    videoInput.addEventListener('change', function () {
        if (videoObjectUrl) {
            URL.revokeObjectURL(videoObjectUrl);
            videoObjectUrl = null;
        }

        videoPreview.removeAttribute('src');
        videoPreview.load();
        videoContainer.classList.add('hidden');
        videoName.textContent = '';

        const file = this.files[0];

        if (!file) return;

        if (file.size > 20 * 1024 * 1024) {
            alert('Ukuran video maksimal 20 MB.');
            this.value = '';
            return;
        }

        const allowedTypes = ['video/mp4', 'video/quicktime', 'video/webm'];

        if (!allowedTypes.includes(file.type)) {
            alert('Format video harus MP4, MOV, atau WEBM.');
            this.value = '';
            return;
        }

        videoObjectUrl = URL.createObjectURL(file);
        videoPreview.src = videoObjectUrl;
        videoName.textContent = file.name;
        videoContainer.classList.remove('hidden');
    });

    window.addEventListener('beforeunload', function () {
        imageObjectUrls.forEach(url => URL.revokeObjectURL(url));

        if (videoObjectUrl) {
            URL.revokeObjectURL(videoObjectUrl);
        }
    });
});
</script>
@endsection