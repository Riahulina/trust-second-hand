@extends('layouts.seller')

@section('title', 'Keuangan dan Pencairan')

@section('content')
@php
    $formatRupiah = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');

    $statusLabels = [
        'held'       => 'Tertahan',
        'pending'    => 'Menunggu',
        'processing' => 'Diproses',
        'partial'    => 'Sebagian Dicairkan',
        'paid'       => 'Berhasil',
        'failed'     => 'Gagal',
    ];

    $statusClasses = [
        'held'       => 'border border-amber-200 bg-amber-50 text-amber-700',
        'pending'    => 'border border-rose-200 bg-[#fff5f6] text-[#d92638]',
        'processing' => 'border border-indigo-200 bg-indigo-50 text-indigo-700',
        'partial'    => 'border border-violet-200 bg-violet-50 text-violet-700',
        'paid'       => 'border border-emerald-200 bg-emerald-50 text-emerald-700',
        'failed'     => 'border border-red-200 bg-red-50 text-red-700',
    ];

    $statusDots = [
        'held'       => 'bg-amber-500',
        'pending'    => 'bg-[#d92638]',
        'processing' => 'bg-indigo-500',
        'partial'    => 'bg-violet-500',
        'paid'       => 'bg-emerald-500',
        'failed'     => 'bg-red-500',
    ];

    $withdrawalStatusLabels = [
        'pending'    => 'Menunggu Persetujuan',
        'processing' => 'Sedang Diproses',
        'paid'       => 'Berhasil Dicairkan',
        'failed'     => 'Gagal',
    ];

    $withdrawalStatusClasses = [
        'pending'    => 'border border-amber-200 bg-amber-50 text-amber-700',
        'processing' => 'border border-indigo-200 bg-indigo-50 text-indigo-700',
        'paid'       => 'border border-emerald-200 bg-emerald-50 text-emerald-700',
        'failed'     => 'border border-red-200 bg-red-50 text-red-700',
    ];

    $withdrawalDots = [
        'pending'    => 'bg-amber-500',
        'processing' => 'bg-indigo-500',
        'paid'       => 'bg-emerald-500',
        'failed'     => 'bg-red-500',
    ];

    $canWithdraw = $primaryBankAccount && $availableBalance > 0;
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Lora:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .tm-seller-page {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    }

    .tm-serif-title {
        font-family: 'Lora', Georgia, serif;
    }

    .tm-card-hover {
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }

    .tm-card-hover:hover {
        transform: translateY(-2px);
        border-color: #fecdd3;
        box-shadow: 0 10px 28px rgba(190, 64, 91, .09);
    }

    .tm-quick {
        transition: background-color .15s, color .15s, border-color .15s, transform .1s;
    }

    .tm-quick:active {
        transform: scale(.96);
    }

    .tm-quick:disabled {
        cursor: not-allowed;
        opacity: .5;
    }
</style>

<div class="tm-seller-page mx-auto max-w-7xl space-y-7">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-3xl border border-rose-100 bg-gradient-to-r from-[#fff5f6] via-[#fff9fa] to-white p-6 shadow-xs sm:p-8">
        <div class="pointer-events-none absolute -right-14 -top-16 h-56 w-56 rounded-full border-[28px] border-rose-100/60"></div>
        <div class="pointer-events-none absolute -bottom-20 right-24 h-40 w-40 rounded-full bg-rose-100/40"></div>

        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200/70 bg-white px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#d92638]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#d92638]"></span>
                    Pengelolaan Toko
                </span>

                <h1 class="tm-serif-title mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Keuangan dan Pencairan
                </h1>

                <p class="mt-1.5 max-w-xl text-sm leading-relaxed text-slate-500">
                    Pantau pendapatan penjualan, ajukan pencairan saldo, dan lihat riwayat pencairan dana toko kamu.
                </p>
            </div>

            @if(\Illuminate\Support\Facades\Route::has('seller.bank-accounts.index'))
                <a href="{{ route('seller.bank-accounts.index') }}"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-rose-200 bg-white px-5 py-2.5 text-sm font-bold text-[#d92638] shadow-xs transition hover:bg-[#d92638] hover:text-white active:scale-95">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 10v9m4-9v9m6-9v9m4-9v9M3 21h18M12 3l9 5H3l9-5z"/>
                    </svg>
                    Kelola Rekening
                </a>
            @endif
        </div>
    </div>

    {{-- FLASH MESSAGE --}}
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

    {{-- SALDO + FORM PENCAIRAN --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-5">

        {{-- SALDO TERSEDIA --}}
        <div class="relative flex flex-col overflow-hidden rounded-3xl bg-gradient-to-br from-[#a8324c] via-[#be405b] to-[#e8798d] p-6 text-white shadow-md sm:p-7 lg:col-span-2">
            <div class="pointer-events-none absolute -right-12 -top-12 h-48 w-48 rounded-full border-[28px] border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-20 -left-8 h-48 w-48 rounded-full bg-white/5"></div>

            <div class="relative flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-wider text-white/80">
                    Saldo Tersedia
                </p>

                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 backdrop-blur-sm">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18v13H3zM3 7l2-4h14l2 4M16 13h2"/>
                    </svg>
                </span>
            </div>

            <p class="relative mt-6 text-3xl font-extrabold tracking-tight sm:text-4xl">
                {{ $formatRupiah($availableBalance) }}
            </p>

            <p class="relative mt-2 text-xs leading-relaxed text-white/80">
                Saldo bersih dari hasil penjualan yang dapat diajukan untuk pencairan.
            </p>

            <div class="relative mt-auto grid grid-cols-3 gap-2.5 pt-7">
                <div class="rounded-xl bg-white/12 p-3 backdrop-blur-sm">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-white/70">Tertahan</p>
                    <p class="mt-1 text-xs font-extrabold sm:text-sm">{{ $formatRupiah($summary['held']['net_amount']) }}</p>
                </div>

                <div class="rounded-xl bg-white/12 p-3 backdrop-blur-sm">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-white/70">Diproses</p>
                    <p class="mt-1 text-xs font-extrabold sm:text-sm">{{ $formatRupiah($summary['processing']['net_amount']) }}</p>
                </div>

                <div class="rounded-xl bg-white/12 p-3 backdrop-blur-sm">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-white/70">Dicairkan</p>
                    <p class="mt-1 text-xs font-extrabold sm:text-sm">{{ $formatRupiah($summary['paid']['net_amount']) }}</p>
                </div>
            </div>
        </div>

        {{-- FORM PENGAJUAN --}}
        <div class="rounded-3xl border border-rose-100 bg-white p-6 shadow-xs sm:p-7 lg:col-span-3">
            <div class="mb-5">
                <h2 class="text-base font-extrabold text-slate-800">
                    Ajukan Pencairan Dana
                </h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">
                    Masukkan nominal yang ingin dicairkan. Kamu bisa mencairkan sebagian atau seluruh saldo tersedia.
                </p>
            </div>

            {{-- REKENING TUJUAN --}}
            @if($primaryBankAccount)
                <div class="mb-5 flex items-center gap-4 rounded-2xl border border-rose-100 bg-[#fff9fa] p-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-rose-200/80 bg-gradient-to-br from-[#fff1f2] to-[#ffe4e6] text-[#d92638]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 10v9m4-9v9m6-9v9m4-9v9M3 21h18M12 3l9 5H3l9-5z"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-rose-400">
                            Dana akan dikirim ke
                        </p>
                        <p class="mt-0.5 truncate text-sm font-extrabold text-slate-800">
                            {{ $primaryBankAccount->bank_name }}
                            <span class="font-semibold text-slate-500">•••• {{ substr($primaryBankAccount->account_number, -4) }}</span>
                        </p>
                        <p class="truncate text-xs text-slate-500">
                            a.n. {{ $primaryBankAccount->account_holder }}
                        </p>
                    </div>

                    <span class="hidden shrink-0 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-emerald-700 sm:inline-flex">
                        Rekening utama
                    </span>
                </div>
            @else
                <div class="mb-5 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-500 text-xs font-bold text-white">!</span>
                    <div class="text-xs leading-relaxed text-amber-800">
                        <p class="font-bold">Belum ada rekening utama</p>
                        <p class="mt-0.5">
                            Tambahkan rekening dan jadikan rekening utama sebelum mengajukan pencairan.
                            @if(\Illuminate\Support\Facades\Route::has('seller.bank-accounts.index'))
                                <a href="{{ route('seller.bank-accounts.index') }}" class="font-bold underline">Tambah rekening</a>
                            @endif
                        </p>
                    </div>
                </div>
            @endif

            <form action="{{ route('seller.payouts.withdraw') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="withdrawal_amount" class="mb-2 block text-xs font-bold text-slate-700">
                        Nominal Pencairan
                    </label>

                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">
                            Rp
                        </span>

                        <input
                            type="number"
                            id="withdrawal_amount"
                            name="amount"
                            min="0.01"
                            max="{{ number_format((float) $availableBalance, 2, '.', '') }}"
                            step="0.01"
                            value="{{ old('amount') }}"
                            placeholder="Masukkan nominal pencairan"
                            required
                            @disabled(!$canWithdraw)
                            class="w-full rounded-xl border border-rose-100 bg-white py-3.5 pl-12 pr-4 text-base font-extrabold text-slate-800 outline-none transition placeholder:text-sm placeholder:font-normal placeholder:text-slate-400 focus:border-[#d92638] focus:ring-2 focus:ring-rose-100 disabled:cursor-not-allowed disabled:bg-slate-50"
                        >
                    </div>

                    @error('amount')
                        <p class="mt-2 text-xs font-semibold text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    {{-- PILIHAN CEPAT --}}
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <span class="text-[11px] font-semibold text-slate-400">Pilih cepat:</span>

                        @foreach([25, 50, 75, 100] as $percent)
                            <button type="button"
                                data-quick="{{ $percent }}"
                                @disabled(!$canWithdraw)
                                class="tm-quick rounded-full border border-rose-200 bg-[#fff5f6] px-3.5 py-1.5 text-xs font-bold text-[#d92638] hover:bg-[#d92638] hover:text-white">
                                {{ $percent === 100 ? 'Semua saldo' : $percent . '%' }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- RINGKASAN PENGAJUAN --}}
                <div class="space-y-2 rounded-2xl border border-dashed border-rose-200 bg-[#fffafb] p-4 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Maksimal pencairan</span>
                        <span class="font-bold text-slate-700">{{ $formatRupiah($availableBalance) }}</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Sisa saldo setelah pengajuan</span>
                        <span id="balanceAfter" class="font-extrabold text-slate-800">{{ $formatRupiah($availableBalance) }}</span>
                    </div>

                    <p id="amountWarning" class="hidden pt-1 text-xs font-semibold text-red-600">
                        Nominal melebihi saldo yang tersedia.
                    </p>
                </div>

                <button
                    type="submit"
                    @disabled(!$canWithdraw)
                    onclick="return confirm('Apakah kamu yakin ingin mengajukan pencairan dengan nominal tersebut?')"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#be405b] px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#a8324c] active:scale-[0.99] disabled:cursor-not-allowed disabled:bg-slate-300"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajukan Pencairan
                </button>

                @if($availableBalance <= 0)
                    <p class="text-center text-xs text-slate-400">
                        Belum ada saldo yang tersedia untuk dicairkan.
                    </p>
                @endif
            </form>
        </div>
    </div>

    {{-- RINGKASAN KEUANGAN --}}
    <div>
        <div class="mb-4 flex items-end justify-between">
            <h2 class="text-base font-bold text-slate-800">Ringkasan Keuangan</h2>
            <span class="text-xs text-slate-400">{{ $payouts->total() }} total data pendapatan</span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- DANA TERTAHAN --}}
            <div class="tm-card-hover relative overflow-hidden rounded-2xl border border-rose-100 bg-white p-5 shadow-xs">
                <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-300 to-amber-500"></span>

                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Dana Tertahan</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-amber-200/80 bg-amber-50 text-amber-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-xl font-extrabold tracking-tight text-slate-800">
                    {{ $formatRupiah($summary['held']['net_amount']) }}
                </p>

                <p class="mt-1.5 text-xs font-medium text-slate-400">
                    {{ $summary['held']['count'] }} data pendapatan
                </p>
            </div>

            {{-- SEDANG DIPROSES --}}
            <div class="tm-card-hover relative overflow-hidden rounded-2xl border border-rose-100 bg-white p-5 shadow-xs">
                <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-indigo-300 to-indigo-500"></span>

                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Sedang Diproses</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-indigo-200/80 bg-indigo-50 text-indigo-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5M5.6 15A8 8 0 0018.4 9M18.4 9A8 8 0 005.6 15"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-xl font-extrabold tracking-tight text-slate-800">
                    {{ $formatRupiah($summary['processing']['net_amount']) }}
                </p>

                <p class="mt-1.5 text-xs font-medium text-slate-400">
                    {{ $summary['processing']['count'] }} data pendapatan
                </p>
            </div>

            {{-- TOTAL DICAIRKAN --}}
            <div class="tm-card-hover relative overflow-hidden rounded-2xl border border-rose-100 bg-white p-5 shadow-xs">
                <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-300 to-emerald-500"></span>

                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Dicairkan</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-emerald-200/80 bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-xl font-extrabold tracking-tight text-emerald-700">
                    {{ $formatRupiah($summary['paid']['net_amount']) }}
                </p>

                <p class="mt-1.5 text-xs font-medium text-slate-400">
                    {{ $summary['paid']['count'] }} data pendapatan
                </p>
            </div>

            {{-- TOTAL BIAYA --}}
            <div class="tm-card-hover relative overflow-hidden rounded-2xl border border-rose-100 bg-white p-5 shadow-xs">
                <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-rose-300 to-[#d92638]"></span>

                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Biaya</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-rose-200 bg-[#fff5f6] text-[#d92638]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6M9.5 8.5h.01M14.5 13.5h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>

                <p class="mt-4 text-xl font-extrabold tracking-tight text-slate-800">
                    {{ $formatRupiah($totalFee) }}
                </p>

                <p class="mt-1.5 text-xs font-medium text-slate-400">
                    Akumulasi biaya dari seluruh pendapatan
                </p>
            </div>

        </div>
    </div>

    {{-- ALUR PENCAIRAN --}}
    <div class="rounded-3xl border border-rose-100 bg-white p-6 shadow-xs sm:p-7">
        <h2 class="text-base font-bold text-slate-800">Alur Pencairan Dana</h2>
        <p class="mt-0.5 text-xs text-slate-500">Tiga langkah sederhana sampai dana masuk ke rekening kamu.</p>

        <div class="relative mt-6 grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div class="pointer-events-none absolute left-[16%] right-[16%] top-5 hidden border-t-2 border-dashed border-rose-200 sm:block"></div>

            @foreach([
                ['1', 'Ajukan Pencairan', 'Masukkan nominal dan kirim pengajuan dari saldo tersedia.'],
                ['2', 'Diproses Admin', 'Admin memeriksa pengajuan. Nominal ditahan selama proses berjalan.'],
                ['3', 'Dana Diterima', 'Dana dikirim ke rekening utama. Jika gagal, saldo dikembalikan.'],
            ] as [$number, $title, $text])
                <div class="relative flex gap-4 sm:flex-col sm:items-center sm:text-center">
                    <span class="relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 border-rose-200 bg-white text-sm font-extrabold text-[#d92638]">
                        {{ $number }}
                    </span>

                    <div>
                        <p class="text-sm font-bold text-slate-800">{{ $title }}</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- RIWAYAT PENGAJUAN PENCAIRAN --}}
    <div class="overflow-hidden rounded-3xl border border-rose-100 bg-white shadow-xs">

        <div class="flex items-center justify-between gap-4 border-b border-rose-100/80 bg-[#fff9fa]/70 p-5 sm:px-7">
            <div>
                <h2 class="text-base font-bold text-slate-800">
                    Riwayat Pengajuan Pencairan
                </h2>

                <p class="mt-0.5 text-xs text-slate-500">
                    Pantau pengajuan pencairan dana yang sudah kamu kirim.
                </p>
            </div>

            <span class="shrink-0 rounded-full border border-rose-200 bg-white px-3 py-1 text-xs font-bold text-[#d92638]">
                {{ $withdrawalRequests->total() }} pengajuan
            </span>
        </div>

        @if($withdrawalRequests->count())

            {{-- DESKTOP --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-rose-100 bg-[#fff5f6]/80 text-xs font-bold uppercase tracking-wider text-rose-900/70">
                        <tr>
                            <th class="px-7 py-4">Tanggal Pengajuan</th>
                            <th class="px-7 py-4">Rekening Tujuan</th>
                            <th class="px-7 py-4">Nominal</th>
                            <th class="px-7 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-rose-50">
                        @foreach($withdrawalRequests as $withdrawal)
                            <tr class="transition-colors hover:bg-[#fff9fa]">
                                <td class="px-7 py-4">
                                    <p class="font-bold text-slate-800">
                                        {{ $withdrawal->created_at?->format('d M Y') ?? '-' }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-slate-400">
                                        Pengajuan #{{ $withdrawal->id }}
                                    </p>
                                </td>

                                <td class="px-7 py-4">
                                    <p class="font-bold text-slate-700">
                                        {{ $withdrawal->bank_name }}
                                    </p>
                                    <p class="text-xs text-slate-400">
                                        •••• {{ substr($withdrawal->account_number, -4) }} · a.n. {{ $withdrawal->account_holder }}
                                    </p>
                                </td>

                                <td class="px-7 py-4">
                                    <p class="font-extrabold text-slate-800">
                                        {{ $formatRupiah($withdrawal->amount) }}
                                    </p>
                                </td>

                                <td class="px-7 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {{ $withdrawalStatusClasses[$withdrawal->status] ?? 'border border-slate-200 bg-slate-100 text-slate-600' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $withdrawalDots[$withdrawal->status] ?? 'bg-slate-400' }}"></span>
                                        {{ $withdrawalStatusLabels[$withdrawal->status] ?? ucfirst($withdrawal->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- MOBILE --}}
            <div class="divide-y divide-rose-50 md:hidden">
                @foreach($withdrawalRequests as $withdrawal)
                    <div class="space-y-3 p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-bold text-slate-800">
                                    Pengajuan #{{ $withdrawal->id }}
                                </p>
                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ $withdrawal->created_at?->format('d M Y, H:i') ?? '-' }}
                                </p>
                            </div>

                            <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {{ $withdrawalStatusClasses[$withdrawal->status] ?? 'border border-slate-200 bg-slate-100 text-slate-600' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $withdrawalDots[$withdrawal->status] ?? 'bg-slate-400' }}"></span>
                                {{ $withdrawalStatusLabels[$withdrawal->status] ?? ucfirst($withdrawal->status) }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-3 text-sm">
                            <span class="text-slate-500">Nominal pengajuan</span>
                            <span class="font-extrabold text-slate-800">
                                {{ $formatRupiah($withdrawal->amount) }}
                            </span>
                        </div>

                        <div class="border-t border-rose-50 pt-3">
                            <p class="text-xs font-bold text-slate-700">
                                {{ $withdrawal->bank_name }}
                            </p>
                            <p class="mt-0.5 text-xs text-slate-400">
                                •••• {{ substr($withdrawal->account_number, -4) }}
                                · a.n. {{ $withdrawal->account_holder }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-rose-100 bg-[#fff9fa]/50 p-5">
                {{ $withdrawalRequests->links() }}
            </div>

        @else
            <div class="relative overflow-hidden px-6 py-14 text-center">
                <div class="pointer-events-none absolute left-1/2 top-6 h-40 w-40 -translate-x-1/2 rounded-full bg-rose-100/50 blur-2xl"></div>

                <div class="relative mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-rose-200 bg-gradient-to-br from-[#fff5f6] to-[#ffe4e6] text-[#d92638] shadow-xs">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.7 0-3 .9-3 2s1.3 2 3 2 3 .9 3 2-1.3 2-3 2m0-8V7m0 10v-1m9-4a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                <h3 class="relative mt-5 font-bold text-slate-800">
                    Belum Ada Pengajuan Pencairan
                </h3>

                <p class="relative mx-auto mt-1.5 max-w-sm text-sm leading-relaxed text-slate-500">
                    Pengajuan pencairan yang kamu kirim nantinya akan muncul di bagian ini.
                </p>

                @if($canWithdraw)
                    <a href="#withdrawal_amount"
                        class="relative mt-5 inline-flex items-center gap-2 rounded-xl bg-[#be405b] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#a8324c] active:scale-95">
                        Ajukan pencairan pertama
                        <span>↑</span>
                    </a>
                @endif
            </div>
        @endif
    </div>

    {{-- RIWAYAT PENDAPATAN TRANSAKSI --}}
    <div class="overflow-hidden rounded-3xl border border-rose-100 bg-white shadow-xs">

        <div class="space-y-4 border-b border-rose-100/80 bg-[#fff9fa]/70 p-5 sm:px-7">
            <div>
                <h2 class="text-base font-bold text-slate-800">
                    Riwayat Pendapatan Transaksi
                </h2>

                <p class="mt-0.5 text-xs text-slate-500">
                    Rincian pendapatan bersih dari setiap transaksi penjualan.
                </p>
            </div>

            {{-- FILTER STATUS --}}
            <div class="-mx-1 flex gap-2 overflow-x-auto px-1 pb-1">
                <a href="{{ route('seller.payouts.index') }}"
                    class="inline-flex shrink-0 items-center gap-2 rounded-full border px-4 py-2 text-xs font-bold transition
                        {{ !$selectedStatus ? 'border-[#d92638] bg-[#d92638] text-white shadow-sm' : 'border-rose-100 bg-white text-slate-600 hover:border-rose-300 hover:text-[#d92638]' }}">
                    Semua
                    <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ !$selectedStatus ? 'bg-white/20' : 'bg-rose-50 text-[#d92638]' }}">
                        {{ $payouts->total() }}
                    </span>
                </a>

                @foreach($statusLabels as $value => $label)
                    <a href="{{ route('seller.payouts.index', ['status' => $value]) }}"
                        class="inline-flex shrink-0 items-center gap-2 rounded-full border px-4 py-2 text-xs font-bold transition
                            {{ $selectedStatus === $value ? 'border-[#d92638] bg-[#d92638] text-white shadow-sm' : 'border-rose-100 bg-white text-slate-600 hover:border-rose-300 hover:text-[#d92638]' }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $selectedStatus === $value ? 'bg-white' : $statusDots[$value] }}"></span>
                        {{ $label }}
                        <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $selectedStatus === $value ? 'bg-white/20' : 'bg-rose-50 text-[#d92638]' }}">
                            {{ $summary[$value]['count'] ?? 0 }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        @if($payouts->count())

            {{-- DESKTOP --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-rose-100 bg-[#fff5f6]/80 text-xs font-bold uppercase tracking-wider text-rose-900/70">
                        <tr>
                            <th class="px-7 py-4">Transaksi</th>
                            <th class="px-7 py-4">Tanggal</th>
                            <th class="px-7 py-4">Rekening Tujuan</th>
                            <th class="px-7 py-4">Nominal Bersih</th>
                            <th class="px-7 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-rose-50">
                        @foreach($payouts as $payout)
                            <tr class="transition-colors hover:bg-[#fff9fa]">
                                <td class="px-7 py-4">
                                    <p class="font-bold text-slate-800">
                                        {{ $payout->transaction?->invoice_number ?? 'Transaksi tidak tersedia' }}
                                    </p>
                                    <p class="mt-0.5 text-xs font-medium text-slate-400">
                                        Payout #{{ $payout->id }}
                                    </p>
                                </td>

                                <td class="px-7 py-4 font-medium text-slate-600">
                                    {{ $payout->created_at?->format('d M Y') ?? '-' }}
                                </td>

                                <td class="px-7 py-4">
                                    @if($payout->bankAccount)
                                        <p class="font-bold text-slate-700">
                                            {{ $payout->bankAccount->bank_name }}
                                        </p>
                                        <p class="text-xs text-slate-400">
                                            •••• {{ substr($payout->bankAccount->account_number, -4) }}
                                        </p>
                                    @else
                                        <span class="text-xs text-slate-400">
                                            Belum ditentukan
                                        </span>
                                    @endif
                                </td>

                                <td class="px-7 py-4">
                                    <p class="font-extrabold text-slate-800">
                                        {{ $formatRupiah($payout->net_amount) }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-slate-400">
                                        Biaya: {{ $formatRupiah($payout->fee) }}
                                    </p>
                                </td>

                                <td class="px-7 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {{ $statusClasses[$payout->status] ?? 'border border-slate-200 bg-slate-100 text-slate-600' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $statusDots[$payout->status] ?? 'bg-slate-400' }}"></span>
                                        {{ $statusLabels[$payout->status] ?? ucfirst($payout->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- MOBILE --}}
            <div class="divide-y divide-rose-50 md:hidden">
                @foreach($payouts as $payout)
                    <div class="space-y-3 p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-bold text-slate-800">
                                    {{ $payout->transaction?->invoice_number ?? 'Transaksi tidak tersedia' }}
                                </p>
                                <p class="mt-0.5 text-xs text-slate-400">
                                    Payout #{{ $payout->id }} ·
                                    {{ $payout->created_at?->format('d M Y') ?? '-' }}
                                </p>
                            </div>

                            <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {{ $statusClasses[$payout->status] ?? 'border border-slate-200 bg-slate-100 text-slate-600' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $statusDots[$payout->status] ?? 'bg-slate-400' }}"></span>
                                {{ $statusLabels[$payout->status] ?? ucfirst($payout->status) }}
                            </span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Nominal bersih</span>
                            <span class="font-extrabold text-slate-800">
                                {{ $formatRupiah($payout->net_amount) }}
                            </span>
                        </div>

                        <div class="flex justify-between text-xs">
                            <span class="text-slate-400">Rekening tujuan</span>
                            <span class="font-semibold text-slate-600">
                                {{ $payout->bankAccount?->bank_name ?? 'Belum ditentukan' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-rose-100 bg-[#fff9fa]/50 p-5">
                {{ $payouts->links() }}
            </div>

        @else
            <div class="relative overflow-hidden px-6 py-14 text-center">
                <div class="pointer-events-none absolute left-1/2 top-6 h-40 w-40 -translate-x-1/2 rounded-full bg-rose-100/50 blur-2xl"></div>

                <div class="relative mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-rose-200 bg-gradient-to-br from-[#fff5f6] to-[#ffe4e6] text-[#d92638] shadow-xs">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6m4 6V7m4 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>

                <h3 class="relative mt-5 font-bold text-slate-800">
                    @if($selectedStatus)
                        Tidak Ada Pendapatan "{{ $statusLabels[$selectedStatus] ?? $selectedStatus }}"
                    @else
                        Belum Ada Riwayat Pendapatan
                    @endif
                </h3>

                <p class="relative mx-auto mt-1.5 max-w-sm text-sm leading-relaxed text-slate-500">
                    @if($selectedStatus)
                        Belum ada data pendapatan dengan status ini. Coba pilih status lain atau tampilkan semua.
                    @else
                        Pendapatan dari transaksi penjualan akan ditampilkan di bagian ini setelah ada pesanan yang selesai.
                    @endif
                </p>

                @if($selectedStatus)
                    <a href="{{ route('seller.payouts.index') }}"
                        class="relative mt-5 inline-flex rounded-xl border border-rose-200 bg-[#fff5f6] px-5 py-2.5 text-xs font-bold text-[#d92638] transition hover:bg-[#d92638] hover:text-white active:scale-95">
                        Tampilkan Semua
                    </a>
                @endif
            </div>
        @endif
    </div>

    {{-- INFORMASI --}}
    <div class="rounded-2xl border border-rose-100 bg-[#fff5f6] p-5">
        <div class="flex gap-3">
            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#d92638] text-xs font-bold text-white">i</span>

            <div>
                <h3 class="text-sm font-bold text-slate-800">
                    Informasi Pencairan Dana
                </h3>

                <p class="mt-1 text-xs leading-relaxed text-slate-600 sm:text-sm">
                    Saldo tersedia berasal dari pendapatan bersih transaksi yang sudah dapat dicairkan.
                    Kamu dapat mengajukan pencairan sebagian atau seluruh saldo.
                    Setelah pengajuan dikirim, nominal tersebut akan ditahan sampai admin menyelesaikan proses pencairan.
                    Jika pengajuan gagal, nominalnya akan dikembalikan ke saldo tersedia.
                </p>
            </div>
        </div>
    </div>

</div>

<script>
(() => {
    const input = document.getElementById('withdrawal_amount');
    if (!input) return;

    const max = parseFloat(input.max) || 0;
    const after = document.getElementById('balanceAfter');
    const warning = document.getElementById('amountWarning');

    const format = value =>
        'Rp ' + Math.max(0, Math.round(value)).toLocaleString('id-ID');

    function update() {
        const value = parseFloat(input.value) || 0;

        after.textContent = format(max - value);

        const over = value > max;
        warning.classList.toggle('hidden', !over);
        input.classList.toggle('border-red-400', over);
    }

    document.querySelectorAll('[data-quick]').forEach(button => {
        button.addEventListener('click', () => {
            if (input.disabled) return;

            const percent = parseFloat(button.dataset.quick) / 100;
            const value = percent >= 1
                ? max
                : Math.floor(max * percent * 100) / 100;

            input.value = value.toFixed(2);
            update();
            input.focus();
        });
    });

    input.addEventListener('input', update);
    update();
})();
</script>
@endsection