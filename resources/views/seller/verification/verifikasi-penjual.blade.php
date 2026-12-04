@extends('layouts.seller')

@section('title', 'Informasi Verifikasi')

@section('content')
@php
    $status = $verification?->status ?? 'not_submitted';

    $statusLabels = [
        'not_submitted' => 'Belum Mengajukan',
        'pending'       => 'Menunggu Pemeriksaan',
        'approved'      => 'Terverifikasi',
        'rejected'      => 'Ditolak',
        'revision'      => 'Perlu Perbaikan',
    ];

    $statusStyles = [
        'not_submitted' => 'border border-slate-200 bg-slate-100 text-slate-700',
        'pending'       => 'border border-amber-200 bg-amber-50 text-amber-700',
        'approved'      => 'border border-emerald-200 bg-emerald-50 text-emerald-700',
        'rejected'      => 'border border-rose-200 bg-rose-50 text-[#d92638]',
        'revision'      => 'border border-orange-200 bg-orange-50 text-orange-700',
    ];

    $statusDots = [
        'not_submitted' => 'bg-slate-400',
        'pending'       => 'bg-amber-500',
        'approved'      => 'bg-emerald-500',
        'rejected'      => 'bg-[#d92638]',
        'revision'      => 'bg-orange-500',
    ];
@endphp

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
            Pengaturan Toko
        </span>
        <h1 class="tm-serif-title mt-2.5 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
            Informasi Verifikasi
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Lengkapi verifikasi identitas agar tokomu memperoleh lencana terverifikasi dan dapat mulai berjualan.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/90 px-5 py-4 text-sm font-medium text-emerald-800 shadow-xs">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500 text-xs text-white">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50/90 px-5 py-4 text-sm text-rose-800 shadow-xs">
            <p class="font-bold">Pengajuan belum berhasil dikirim:</p>
            <ul class="mt-2 list-inside list-disc space-y-1 text-rose-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- KARTU STATUS VERIFIKASI --}}
    <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-xs">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-800">
                    Status Pengajuan
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Status terbaru pemeriksaan identitas toko kamu.
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full px-4 py-2 text-xs font-bold tracking-wide {{ $statusStyles[$status] ?? 'bg-slate-100 text-slate-700' }}">
                <span class="h-2 w-2 rounded-full {{ $statusDots[$status] ?? 'bg-slate-400' }}"></span>
                {{ $statusLabels[$status] ?? 'Belum Mengajukan' }}
            </span>
        </div>

        @if($verification)
            <div class="mt-5 grid gap-4 border-t border-rose-50 pt-5 sm:grid-cols-3">
                <div class="rounded-xl border border-rose-100/70 bg-[#fff9fa] p-3.5">
                    <p class="text-xs font-semibold text-slate-400">Nama Lengkap</p>
                    <p class="mt-1 text-sm font-bold text-slate-800">
                        {{ $verification->full_name }}
                    </p>
                </div>

                <div class="rounded-xl border border-rose-100/70 bg-[#fff9fa] p-3.5">
                    <p class="text-xs font-semibold text-slate-400">Tanggal Pengajuan</p>
                    <p class="mt-1 text-sm font-bold text-slate-800">
                        {{ $verification->submitted_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

                @if($verification->reviewed_at)
                    <div class="rounded-xl border border-rose-100/70 bg-[#fff9fa] p-3.5">
                        <p class="text-xs font-semibold text-slate-400">Tanggal Pemeriksaan</p>
                        <p class="mt-1 text-sm font-bold text-slate-800">
                            {{ $verification->reviewed_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                @endif
            </div>

            @if($verification->admin_note)
                <div class="mt-5 rounded-2xl border border-rose-100 bg-[#fff5f6] p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#d92638]">
                        Catatan dari Admin
                    </p>
                    <p class="mt-1.5 text-sm leading-6 text-slate-700">
                        {{ $verification->admin_note }}
                    </p>
                </div>
            @endif

            @if($status === 'pending')
                <div class="mt-5 flex items-start gap-3 rounded-2xl border border-amber-200/80 bg-amber-50/80 p-4 text-sm text-amber-800">
                    <span class="mt-0.5 text-base">⏳</span>
                    <p>Pengajuan kamu sedang diperiksa oleh admin. Kamu belum dapat mengirim pengajuan baru selama proses pemeriksaan berlangsung.</p>
                </div>
            @elseif($status === 'approved')
                <div class="mt-5 flex items-start gap-3 rounded-2xl border border-emerald-200/80 bg-emerald-50/80 p-4 text-sm text-emerald-800">
                    <span class="mt-0.5 text-base">✅</span>
                    <p>Identitas toko kamu telah berhasil diverifikasi. Terima kasih telah melengkapi proses verifikasi.</p>
                </div>
            @elseif($status === 'rejected')
                <div class="mt-5 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50/80 p-4 text-sm text-rose-800">
                    <span class="mt-0.5 text-base">⚠️</span>
                    <p>Pengajuan verifikasi ditolak. Silakan baca catatan admin dan periksa kembali data sebelum mengajukan ulang.</p>
                </div>
            @elseif($status === 'revision')
                <div class="mt-5 flex items-start gap-3 rounded-2xl border border-orange-200/80 bg-orange-50/80 p-4 text-sm text-orange-800">
                    <span class="mt-0.5 text-base">📝</span>
                    <p>Pengajuan membutuhkan perbaikan. Silakan sesuaikan data dan dokumen berdasarkan catatan admin.</p>
                </div>
            @endif
        @else
            <div class="mt-5 flex items-start gap-3 rounded-2xl border border-rose-200/80 bg-[#fff5f6] p-4 text-sm leading-6 text-slate-700">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#d92638] text-xs font-bold text-white">i</span>
                <p>Kamu belum mengajukan verifikasi identitas. Silakan lengkapi formulir di bawah ini untuk memulai proses verifikasi toko.</p>
            </div>
        @endif
    </div>

    {{-- FORM PENGAJUAN --}}
    @if($canSubmit)
        <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-xs">
            <div class="flex items-center gap-3 border-b border-rose-50 pb-4">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#fff1f2] text-[#d92638]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/>
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-bold text-slate-800">
                        Formulir Verifikasi Identitas
                    </h2>
                    <p class="text-xs text-slate-500">
                        Masukkan data sesuai identitas asli dan unggah dokumen yang diminta.
                    </p>
                </div>
            </div>

            <form
                action="{{ route('seller.verification.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="mt-6 space-y-5"
            >
                @csrf

                <div class="grid gap-5 md:grid-cols-2">
                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="full_name" class="mb-2 block text-sm font-bold text-slate-700">
                            Nama Lengkap Sesuai KTP <span class="text-[#d92638]">*</span>
                        </label>
                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            value="{{ old('full_name', $verification?->full_name) }}"
                            required
                            maxlength="255"
                            placeholder="Masukkan nama lengkap"
                            class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100"
                        >
                        @error('full_name')
                            <p class="mt-1.5 text-xs font-semibold text-[#d92638]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NIK --}}
                    <div>
                        <label for="identity_number" class="mb-2 block text-sm font-bold text-slate-700">
                            Nomor Induk Kependudukan (NIK) <span class="text-[#d92638]">*</span>
                        </label>
                        <input
                            type="text"
                            id="identity_number"
                            name="identity_number"
                            value="{{ old('identity_number') }}"
                            required
                            inputmode="numeric"
                            maxlength="16"
                            minlength="16"
                            pattern="[0-9]{16}"
                            placeholder="Masukkan 16 digit NIK"
                            class="w-full rounded-xl border border-rose-100 bg-[#fff9fa]/40 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:bg-white focus:ring-2 focus:ring-rose-100"
                        >
                        <p class="mt-1.5 text-xs text-slate-400">
                            NIK harus terdiri dari 16 digit angka.
                        </p>
                        @error('identity_number')
                            <p class="mt-1.5 text-xs font-semibold text-[#d92638]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Foto KTP --}}
                <div>
                    <label for="id_card" class="mb-2 block text-sm font-bold text-slate-700">
                        Foto KTP <span class="text-[#d92638]">*</span>
                    </label>
                    <input
                        type="file"
                        id="id_card"
                        name="id_card"
                        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                        required
                        class="block w-full rounded-xl border border-dashed border-rose-200 bg-[#fff9fa] p-2.5 text-sm text-slate-600 transition hover:border-rose-300 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#d92638] file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-[#b91c2c]"
                    >
                    <p class="mt-1.5 text-xs text-slate-400">
                        Format JPG atau PNG, maksimal 4 MB. Pastikan tulisan pada KTP terbaca jelas.
                    </p>
                    @error('id_card')
                        <p class="mt-1.5 text-xs font-semibold text-[#d92638]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    {{-- Selfie --}}
                    <div>
                        <label for="selfie" class="mb-2 block text-sm font-bold text-slate-700">
                            Foto Selfie dengan KTP
                            <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <input
                            type="file"
                            id="selfie"
                            name="selfie"
                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                            class="block w-full rounded-xl border border-dashed border-rose-200 bg-[#fff9fa] p-2.5 text-sm text-slate-600 transition hover:border-rose-300 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#fff1f2] file:px-4 file:py-2 file:text-xs file:font-bold file:text-[#d92638] hover:file:bg-rose-100"
                        >
                        <p class="mt-1.5 text-xs text-slate-400">
                            Format JPG atau PNG, maksimal 4 MB.
                        </p>
                        @error('selfie')
                            <p class="mt-1.5 text-xs font-semibold text-[#d92638]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Dokumen Tambahan --}}
                    <div>
                        <label for="extra_document" class="mb-2 block text-sm font-bold text-slate-700">
                            Dokumen Tambahan
                            <span class="font-normal text-slate-400">(Opsional)</span>
                        </label>
                        <input
                            type="file"
                            id="extra_document"
                            name="extra_document"
                            accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                            class="block w-full rounded-xl border border-dashed border-rose-200 bg-[#fff9fa] p-2.5 text-sm text-slate-600 transition hover:border-rose-300 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#fff1f2] file:px-4 file:py-2 file:text-xs file:font-bold file:text-[#d92638] hover:file:bg-rose-100"
                        >
                        <p class="mt-1.5 text-xs text-slate-400">
                            Format JPG, PNG, atau PDF, maksimal 4 MB.
                        </p>
                        @error('extra_document')
                            <p class="mt-1.5 text-xs font-semibold text-[#d92638]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Informasi Privasi --}}
                <div class="rounded-2xl border border-rose-100 bg-[#fff5f6] p-4">
                    <div class="flex gap-3">
                        <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white text-[#d92638] shadow-2xs">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800">
                                Perlindungan Data Identitas
                            </p>
                            <p class="mt-0.5 text-xs leading-5 text-slate-600">
                                Dokumen identitas disimpan secara aman pada penyimpanan privat dan hanya digunakan untuk keperluan pemeriksaan verifikasi oleh admin.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Tombol Submit --}}
                <div class="flex flex-col gap-3 border-t border-rose-50 pt-5 sm:flex-row sm:justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#e11d48] to-[#be123c] px-7 py-3 text-sm font-bold text-white shadow-md shadow-rose-500/20 transition-all duration-200 hover:-translate-y-0.5 hover:from-[#be123c] hover:to-[#9f1239] hover:shadow-lg hover:shadow-rose-500/30 active:scale-95"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Kirim Pengajuan Verifikasi</span>
                    </button>
                </div>
            </form>
        </div>
    @endif

</div>
@endsection