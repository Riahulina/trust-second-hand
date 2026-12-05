@extends('layouts.seller')

@section('title', 'Profil Toko')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Lora:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    .tm-seller-page { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
    .tm-serif-title { font-family: 'Lora', Georgia, serif; }
</style>

<div class="tm-seller-page mx-auto max-w-5xl space-y-6">

    {{-- HEADER --}}
    <div class="rounded-2xl border border-rose-100 bg-gradient-to-r from-[#fff5f6] via-[#fff9fa] to-white p-6 shadow-xs">
        <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200/70 bg-white px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#d92638]">
            <span class="h-1.5 w-1.5 rounded-full bg-[#d92638]"></span>
            Pengelolaan Toko
        </span>
        <h1 class="tm-serif-title mt-2.5 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
            Profil Toko
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Kelola identitas, status operasional, dan pengaturan toko kamu di TRUSTMARKET.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/90 px-5 py-4 text-sm font-medium text-emerald-800 shadow-xs">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500 text-xs text-white">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50/90 px-5 py-4 text-sm font-medium text-rose-800 shadow-xs">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#d92638] text-xs text-white">!</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50/90 px-5 py-4 text-sm text-rose-800 shadow-xs">
            <p class="mb-2 font-bold">Periksa kembali data yang kamu masukkan:</p>
            <ul class="list-inside list-disc space-y-1 text-rose-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATUS TOKO --}}
    <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-xs">
        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">

            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border
                    {{ $profile->is_store_active
                        ? 'border-emerald-200 bg-emerald-50 text-emerald-600'
                        : 'border-amber-200 bg-amber-50 text-amber-600' }}">

                    @if($profile->is_store_active)
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    @else
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M4.93 19h14.14c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.2 16c-.77 1.33.19 3 1.73 3z"/>
                        </svg>
                    @endif
                </div>

                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 class="text-base font-bold text-slate-800">Status Toko</h2>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-0.5 text-xs font-bold
                            {{ $profile->is_store_active
                                ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/80'
                                : 'bg-amber-50 text-amber-700 border border-amber-200/80' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $profile->is_store_active ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            {{ $profile->is_store_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    @if($profile->is_store_active)
                        <p class="mt-1 text-sm text-slate-500">
                            Toko sedang beroperasi dan produkmu dapat dilihat oleh pembeli.
                        </p>
                    @else
                        <p class="mt-1 text-sm text-slate-500">
                            Toko sedang tidak aktif dan sementara disembunyikan dari katalog.
                        </p>
                    @endif
                </div>
            </div>

            <div>
                @if($profile->is_store_active)
                    <form action="{{ route('seller.profile.deactivate') }}" method="POST">
                        @csrf
                        <button type="submit"
                            onclick="return confirm('Apakah kamu yakin ingin menonaktifkan toko?')"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-rose-200 bg-[#fff5f6] px-5 py-3 text-sm font-bold text-[#d92638] transition hover:bg-[#d92638] hover:text-white active:scale-95">
                            Nonaktifkan Toko
                        </button>
                    </form>
                @else
                    <form action="{{ route('seller.profile.activate') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#e11d48] to-[#be123c] px-5 py-3 text-sm font-bold text-white shadow-md shadow-rose-500/20 transition hover:from-[#be123c] hover:to-[#9f1239] active:scale-95">
                            Aktifkan Toko
                        </button>
                    </form>
                @endif
            </div>

        </div>

        <div class="mt-5 rounded-2xl border border-rose-100/80 bg-[#fff9fa] p-4">
            <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                <span class="font-medium text-slate-600">Status verifikasi identitas:</span>

                @if($latestVerification?->status === 'approved')
                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">✓ Disetujui</span>
                @elseif($latestVerification?->status === 'pending')
                    <span class="rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">⏳ Menunggu pemeriksaan</span>
                @elseif($latestVerification?->status === 'revision')
                    <span class="rounded-full border border-orange-200 bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700">📝 Perlu revisi</span>
                @elseif($latestVerification?->status === 'rejected')
                    <span class="rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-bold text-[#d92638]">✕ Ditolak</span>
                @else
                    <span class="rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-bold text-slate-500">Belum mengajukan verifikasi</span>
                @endif
            </div>

            @if($latestVerification?->status !== 'approved')
                <p class="mt-2.5 border-t border-rose-100/60 pt-2.5 text-xs leading-relaxed text-slate-500">
                    Toko hanya dapat diaktifkan setelah pengajuan verifikasi identitas kamu disetujui oleh admin.
                </p>
            @endif
        </div>
    </div>

    {{-- FORMULIR INFORMASI TOKO --}}
    <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-xs">

        <div class="flex items-center gap-3 border-b border-rose-50 pb-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#fff1f2] text-[#d92638]">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z"/>
                </svg>
            </span>
            <div>
                <h2 class="text-base font-bold text-slate-800">
                    Informasi Toko
                </h2>
                <p class="text-xs text-slate-500">
                    Perbarui profil dan detail kontak yang akan ditampilkan pada halaman toko publik.
                </p>
            </div>
        </div>

        <form action="{{ route('seller.profile.update') }}"
            method="POST"
            enctype="multipart/form-data"
            class="mt-6 space-y-6">

            @csrf
            @method('PUT')

            {{-- LOGO TOKO --}}
            <div>
                <label class="mb-3 block text-sm font-bold text-slate-700">
                    Logo Toko
                </label>

                <div class="flex flex-col gap-5 rounded-2xl border border-rose-100/80 bg-[#fff9fa]/60 p-4 sm:flex-row sm:items-center">
                    <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-rose-200/80 bg-gradient-to-br from-[#fff1f2] to-[#ffe4e6] shadow-2xs">
                        @if($profile->store_logo)
                            <img src="{{ asset('storage/' . $profile->store_logo) }}"
                                alt="Logo Toko"
                                class="h-full w-full object-cover">
                        @else
                            <span class="text-3xl font-extrabold text-[#d92638]">
                                {{ strtoupper(substr($profile->store_name, 0, 1)) }}
                            </span>
                        @endif
                    </div>

                    <div class="flex-1">
                        <input type="file"
                            name="store_logo"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="block w-full rounded-xl border border-dashed border-rose-200 bg-white p-2.5 text-sm text-slate-600 transition hover:border-rose-300 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#d92638] file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-[#b91c2c]">

                        <p class="mt-2 text-xs text-slate-400">
                            Format JPG, JPEG, PNG, atau WEBP. Disarankan rasio 1:1 (persegi), maksimal 2 MB.
                        </p>
                    </div>
                </div>
            </div>

            {{-- NAMA TOKO --}}
            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Nama Toko <span class="text-[#d92638]">*</span>
                </label>

                <input type="text"
                    name="store_name"
                    value="{{ old('store_name', $profile->store_name) }}"
                    required
                    class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm font-medium text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
            </div>

            {{-- DESKRIPSI TOKO --}}
            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Deskripsi Toko
                </label>

                <textarea name="store_description"
                    rows="4"
                    placeholder="Ceritakan sedikit tentang toko dan barang bekas berkualitas yang kamu jual..."
                    class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">{{ old('store_description', $profile->store_description) }}</textarea>
            </div>

            {{-- NOMOR TELEPON DAN KOTA --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Nomor Telepon Toko
                    </label>

                    <input type="text"
                        name="store_phone"
                        value="{{ old('store_phone', $profile->store_phone) }}"
                        placeholder="Contoh: 081234567890"
                        class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Provinsi Asal Pengiriman
                    </label>

                    <select name="province" required
                        class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                        <option value="">Pilih provinsi</option>
                        @foreach (array_keys(config('provinces')) as $prov)
                            <option value="{{ $prov }}" @selected(old('province', $profile->province) === $prov)>{{ $prov }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Kota Asal Pengiriman
                    </label>

                    <input type="text"
                        name="city"
                        value="{{ old('city', $profile->city) }}"
                        placeholder="Contoh: Medan"
                        class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100">
                </div>
            </div>

            {{-- REPUTASI TOKO --}}
            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-rose-100 bg-gradient-to-r from-[#fff5f6] to-[#fff9fa] p-4 sm:flex-row sm:items-center">
                <div>
                    <p class="text-sm font-bold text-slate-800">
                        Reputasi Toko
                    </p>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Dihitung otomatis berdasarkan ulasan pembeli dari transaksi selesai.
                    </p>
                </div>

                <div class="flex items-center gap-2.5 rounded-xl border border-rose-100 bg-white px-4 py-2.5 shadow-2xs">
                    <span class="text-lg text-amber-500">★</span>
                    <span class="text-lg font-extrabold text-[#d92638]">
                        {{ number_format((float) $profile->rating_average, 2) }}
                    </span>
                    <span class="text-xs font-semibold text-slate-400">
                        ({{ $profile->rating_count }} ulasan)
                    </span>
                </div>
            </div>

            {{-- TOMBOL SIMPAN --}}
            <div class="flex justify-end border-t border-rose-50 pt-5">
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#e11d48] to-[#be123c] px-7 py-3 text-sm font-bold text-white shadow-md shadow-rose-500/20 transition-all duration-200 hover:-translate-y-0.5 hover:from-[#be123c] hover:to-[#9f1239] hover:shadow-lg hover:shadow-rose-500/30 active:scale-95">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>

        </form>

    </div>

</div>
@endsection