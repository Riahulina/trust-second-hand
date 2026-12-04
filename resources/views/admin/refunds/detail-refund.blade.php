
@extends('layouts.admin')

@section('content')
@php
    $statusLabels = [
        'requested' => 'Menunggu Tanggapan Penjual',
        'seller_responded' => 'Sudah Ditanggapi Penjual',
        'under_review' => 'Sedang Diperiksa Admin',
        'approved' => 'Refund Disetujui',
        'rejected' => 'Refund Ditolak',
        'completed' => 'Refund Selesai',
    ];

    $statusStyles = [
        'requested' => 'bg-amber-50 text-amber-700',
        'seller_responded' => 'bg-blue-50 text-blue-700',
        'under_review' => 'bg-violet-50 text-violet-700',
        'approved' => 'bg-emerald-50 text-emerald-700',
        'rejected' => 'bg-rose-50 text-rose-700',
        'completed' => 'bg-slate-100 text-slate-700',
    ];

    $reasonLabels = [
        'not_as_described' => 'Barang tidak sesuai deskripsi',
        'damaged' => 'Barang rusak',
        'wrong_item' => 'Barang yang diterima salah',
        'other' => 'Alasan lainnya',
    ];

    $openStatuses = ['requested', 'seller_responded', 'under_review'];
    $canBeDecided = in_array($refund->status, $openStatuses, true);
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('admin.refunds.index') }}"
               class="mb-3 inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-800">
                <span>←</span> Kembali ke Daftar Refund
            </a>

            <h1 class="text-2xl font-bold text-slate-800">
                Detail Pengajuan Refund
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Refund #{{ $refund->id }}
                · {{ $refund->transaction?->invoice_number ?? 'Transaksi tidak tersedia' }}
            </p>
        </div>

        <span class="inline-flex rounded-full px-4 py-2 text-sm font-semibold {{ $statusStyles[$refund->status] ?? 'bg-slate-100 text-slate-600' }}">
            {{ $statusLabels[$refund->status] ?? ucfirst($refund->status) }}
        </span>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <p class="mb-2 font-semibold">Ada data yang perlu diperbaiki:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Informasi utama --}}
        <div class="space-y-6 xl:col-span-2">

            {{-- Informasi pengajuan --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-semibold text-slate-800">
                    Informasi Pengajuan
                </h2>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-slate-500">Nama Pembeli</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $refund->buyer?->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Nomor Invoice</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $refund->transaction?->invoice_number ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Nama Toko Penjual</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $refund->transaction?->sellerProfile?->store_name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Total Pembayaran</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            Rp{{ number_format((float) ($refund->transaction?->total_amount ?? 0), 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Alasan Refund</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $reasonLabels[$refund->reason_type] ?? ucfirst($refund->reason_type) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Tanggal Pengajuan</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $refund->created_at?->format('d M Y, H:i') ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="mt-5 border-t border-slate-100 pt-5">
                    <p class="text-xs text-slate-500">Deskripsi / Alasan Pembeli</p>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $refund->description }}</p>
                </div>
            </div>

            {{-- Bukti refund --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-800">Bukti Pengajuan</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Foto atau video yang dilampirkan pembeli.
                </p>

                @if ($refund->evidences->isNotEmpty())
                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @foreach ($refund->evidences as $evidence)
                            <div class="overflow-hidden rounded-xl border border-slate-200">
                                @if ($evidence->file_type === 'image')
                                    <a href="{{ route('admin.refunds.evidence', [$refund->id, $evidence->id]) }}"
                                       target="_blank"
                                       rel="noopener">
                                        <img
                                            src="{{ route('admin.refunds.evidence', [$refund->id, $evidence->id]) }}"
                                            alt="Bukti refund"
                                            class="h-56 w-full bg-slate-50 object-contain"
                                        >
                                    </a>
                                @else
                                    <video
                                        controls
                                        preload="metadata"
                                        class="h-56 w-full bg-slate-900 object-contain"
                                    >
                                        <source
                                            src="{{ route('admin.refunds.evidence', [$refund->id, $evidence->id]) }}"
                                        >
                                        Browser tidak mendukung pemutaran video.
                                    </video>
                                @endif

                                <div class="border-t border-slate-100 px-3 py-2">
                                    <span class="text-xs font-medium text-slate-600">
                                        Bukti {{ ucfirst($evidence->file_type) }} #{{ $evidence->id }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mt-4 rounded-lg bg-slate-50 p-4 text-sm text-slate-500">
                        Tidak ada bukti yang dilampirkan.
                    </p>
                @endif
            </div>

            {{-- Tanggapan penjual --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-800">Tanggapan Penjual</h2>

                @if ($refund->seller_response)
                    <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-700">
                        {{ $refund->seller_response }}
                    </p>

                    <p class="mt-3 text-xs text-slate-400">
                        Ditanggapi pada:
                        {{ $refund->seller_responded_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                @else
                    <p class="mt-3 text-sm text-slate-500">
                        Penjual belum memberikan tanggapan.
                    </p>
                @endif
            </div>

            {{-- Riwayat refund --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-800">Riwayat Aktivitas Refund</h2>

                @if ($refund->logs->isNotEmpty())
                    <div class="mt-5 space-y-5">
                        @foreach ($refund->logs->sortBy('created_at') as $log)
                            <div class="relative border-l-2 border-blue-100 pb-1 pl-5 last:border-transparent">
                                <span class="absolute -left-[7px] top-1 h-3 w-3 rounded-full bg-blue-500 ring-4 ring-white"></span>

                                <p class="text-sm font-semibold text-slate-800">
                                    {{ ucwords(str_replace('_', ' ', $log->action)) }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $log->actor?->name ?? 'Sistem' }}
                                    · {{ $log->created_at?->format('d M Y, H:i') }}
                                </p>

                                @if ($log->from_status || $log->to_status)
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $log->from_status ?? 'Awal' }}
                                        →
                                        {{ $log->to_status ?? '-' }}
                                    </p>
                                @endif

                                @if ($log->note)
                                    <p class="mt-2 whitespace-pre-line text-sm text-slate-600">
                                        {{ $log->note }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mt-3 text-sm text-slate-500">
                        Belum ada riwayat aktivitas.
                    </p>
                @endif
            </div>
        </div>

        {{-- Panel tindakan admin --}}
        <div class="space-y-6">

            {{-- Rekening tujuan --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-800">Rekening Tujuan Refund</h2>

                <div class="mt-4 space-y-4">
                    <div>
                        <p class="text-xs text-slate-500">Bank</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $refund->refund_bank_name ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Nomor Rekening</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $refund->refund_account_number ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Nama Pemilik Rekening</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $refund->refund_account_holder ?: '-' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Keputusan refund --}}
            @if (in_array($refund->status, ['requested', 'seller_responded'], true))
                <div class="rounded-xl border border-blue-200 bg-blue-50 p-5">
                    <h2 class="font-semibold text-blue-900">Mulai Pemeriksaan</h2>
                    <p class="mt-2 text-sm text-blue-800">
                        Pengajuan ini siap diperiksa oleh admin.
                    </p>

                    <form method="POST"
                          action="{{ route('admin.refunds.review', $refund->id) }}"
                          class="mt-4">
                        @csrf
                        <button type="submit"
                                onclick="return confirm('Mulai pemeriksaan pengajuan refund ini?')"
                                class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                            Mulai Pemeriksaan
                        </button>
                    </form>
                </div>
            @endif

            @if ($refund->status === 'under_review')
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="font-semibold text-slate-800">Setujui Refund</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Masukkan nominal yang akan dikembalikan kepada pembeli.
                    </p>

                    <form method="POST"
                          action="{{ route('admin.refunds.approve', $refund->id) }}"
                          class="mt-4 space-y-4">
                        @csrf

                        <div>
                            <label for="refund_amount" class="mb-1 block text-sm font-medium text-slate-700">
                                Nominal Refund (Rp)
                            </label>
                            <input
                                type="number"
                                name="refund_amount"
                                id="refund_amount"
                                min="1"
                                max="{{ (float) ($refund->transaction?->total_amount ?? 0) }}"
                                step="1"
                                placeholder="Kosongkan untuk refund penuh"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                            >
                            <p class="mt-1 text-xs text-slate-500">
                                Maksimal Rp{{ number_format((float) ($refund->transaction?->total_amount ?? 0), 0, ',', '.') }}.
                                Kosongkan jika ingin mengembalikan seluruh pembayaran.
                            </p>
                        </div>

                        <div>
                            <label for="approve_note" class="mb-1 block text-sm font-medium text-slate-700">
                                Catatan Admin
                            </label>
                            <textarea
                                name="admin_decision_note"
                                id="approve_note"
                                rows="3"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                                placeholder="Catatan keputusan (opsional)"
                            ></textarea>
                        </div>

                        <button type="submit"
                                onclick="return confirm('Setujui pengajuan refund ini?')"
                                class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                            Setujui Refund
                        </button>
                    </form>
                </div>

                <div class="rounded-xl border border-rose-200 bg-white p-5 shadow-sm">
                    <h2 class="font-semibold text-slate-800">Tolak Refund</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Berikan alasan yang jelas jika pengajuan ditolak.
                    </p>

                    <form method="POST"
                          action="{{ route('admin.refunds.reject', $refund->id) }}"
                          class="mt-4 space-y-4">
                        @csrf

                        <div>
                            <label for="reject_note" class="mb-1 block text-sm font-medium text-slate-700">
                                Alasan Penolakan
                            </label>
                            <textarea
                                name="admin_decision_note"
                                id="reject_note"
                                rows="4"
                                required
                                minlength="5"
                                maxlength="1000"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-100"
                                placeholder="Tuliskan alasan penolakan..."
                            ></textarea>
                        </div>

                        <button type="submit"
                                onclick="return confirm('Tolak pengajuan refund ini? Transaksi akan dilanjutkan.')"
                                class="w-full rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
                            Tolak Refund
                        </button>
                    </form>
                </div>
            @endif

            {{-- Penyelesaian refund --}}
            @if ($refund->status === 'approved')
                <div class="rounded-xl border border-emerald-200 bg-white p-5 shadow-sm">
                    <h2 class="font-semibold text-slate-800">Selesaikan Refund</h2>

                    <div class="mt-3 rounded-lg bg-emerald-50 p-3">
                        <p class="text-xs text-emerald-700">Nominal yang harus dikembalikan</p>
                        <p class="mt-1 text-xl font-bold text-emerald-800">
                            Rp{{ number_format((float) $refund->refund_amount, 0, ',', '.') }}
                        </p>
                    </div>

                    <form method="POST"
                          action="{{ route('admin.refunds.complete', $refund->id) }}"
                          class="mt-4 space-y-4">
                        @csrf

                        <div>
                            <label for="reference" class="mb-1 block text-sm font-medium text-slate-700">
                                Nomor Referensi Transfer
                            </label>
                            <input
                                type="text"
                                name="reference"
                                id="reference"
                                required
                                maxlength="100"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                                placeholder="Masukkan nomor referensi transfer"
                            >
                        </div>

                        <label class="flex items-start gap-3 rounded-lg bg-slate-50 p-3">
                            <input
                                type="checkbox"
                                name="restock"
                                value="1"
                                class="mt-1 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                            >
                            <span>
                                <span class="block text-sm font-medium text-slate-700">
                                    Kembalikan barang ke stok
                                </span>
                                <span class="mt-1 block text-xs text-slate-500">
                                    Hanya berlaku untuk refund penuh.
                                </span>
                            </span>
                        </label>

                        <button type="submit"
                                onclick="return confirm('Pastikan dana sudah benar-benar ditransfer ke rekening pembeli. Tandai refund selesai?')"
                                class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                            Tandai Refund Selesai
                        </button>
                    </form>
                </div>
            @endif

            {{-- Catatan keputusan --}}
            @if ($refund->admin_decision_note)
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="font-semibold text-slate-800">Catatan Keputusan Admin</h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-600">
                        {{ $refund->admin_decision_note }}
                    </p>

                    <p class="mt-3 text-xs text-slate-400">
                        {{ $refund->decider?->name ?? 'Admin' }}
                        · {{ $refund->decided_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>
            @endif

            {{-- Informasi penyelesaian --}}
            @if ($refund->status === 'completed')
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-5">
                    <h2 class="font-semibold text-emerald-800">Refund Telah Selesai</h2>
                    <p class="mt-2 text-sm text-emerald-700">
                        Referensi transfer: {{ $refund->refund_reference ?: '-' }}
                    </p>
                    <p class="mt-1 text-sm text-emerald-700">
                        Diselesaikan:
                        {{ $refund->completed_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                    <p class="mt-1 text-sm text-emerald-700">
                        Stok dikembalikan: {{ $refund->restocked ? 'Ya' : 'Tidak' }}
                    </p>
                </div>
            @endif

            @if ($refund->status === 'rejected')
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-5">
                    <h2 class="font-semibold text-rose-800">Pengajuan Ditolak</h2>
                    <p class="mt-2 text-sm text-rose-700">
                        Pengajuan refund ini telah ditolak dan transaksi dilanjutkan.
                    </p>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection