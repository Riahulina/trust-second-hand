
@extends('layouts.admin')

@section('content')
@php
    $statusLabels = [
        'pending' => 'Menunggu',
        'reviewed' => 'Sedang Ditinjau',
        'resolved' => 'Selesai',
        'dismissed' => 'Ditolak',
    ];

    $statusStyles = [
        'pending' => 'bg-amber-50 text-amber-700',
        'reviewed' => 'bg-blue-50 text-blue-700',
        'resolved' => 'bg-emerald-50 text-emerald-700',
        'dismissed' => 'bg-rose-50 text-rose-700',
    ];

    $reasonLabels = [
        'fraud' => 'Penipuan',
        'fake_item' => 'Barang Palsu',
        'not_as_described' => 'Barang Tidak Sesuai Deskripsi',
        'prohibited_item' => 'Barang Terlarang',
        'harassment' => 'Pelecehan',
        'other' => 'Lainnya',
    ];

    $isClosed = in_array($report->status, ['resolved', 'dismissed'], true);
@endphp

<div class="space-y-6">

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('admin.reports.index') }}"
               class="mb-3 inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-800">
                ← Kembali ke Daftar Laporan
            </a>

            <h1 class="text-2xl font-bold text-slate-800">
                Detail Laporan #{{ $report->id }}
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Dikirim pada {{ $report->created_at?->format('d M Y, H:i') ?? '-' }}
            </p>
        </div>

        <span class="inline-flex rounded-full px-4 py-2 text-sm font-semibold {{ $statusStyles[$report->status] ?? 'bg-slate-100 text-slate-600' }}">
            {{ $statusLabels[$report->status] ?? ucfirst($report->status) }}
        </span>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        <div class="space-y-6 xl:col-span-2">

            {{-- Informasi pelapor --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-800">Informasi Pelapor</h2>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-slate-500">Nama</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $report->reporter?->name ?? 'Pengguna tidak tersedia' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Email</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $report->reporter?->email ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Informasi target laporan --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-800">Objek yang Dilaporkan</h2>

                <div class="mt-4 space-y-4">
                    <div>
                        <p class="text-xs text-slate-500">Pengguna yang Dilaporkan</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $report->reportedUser?->name ?? 'Tidak ada / pengguna tidak tersedia' }}
                        </p>
                        @if ($report->reportedUser?->email)
                            <p class="mt-1 text-sm text-slate-500">
                                {{ $report->reportedUser->email }}
                            </p>
                        @endif
                    </div>

                    <div class="border-t border-slate-100 pt-4">
                        <p class="text-xs text-slate-500">Produk yang Dilaporkan</p>
                        @if ($report->product)
                            <p class="mt-1 font-medium text-slate-800">
                                {{ data_get($report->product, 'name') ?? data_get($report->product, 'title') ?? 'Produk #' . $report->product_id }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                ID Produk: {{ $report->product_id }}
                            </p>
                        @else
                            <p class="mt-1 text-sm text-slate-500">
                                Tidak ada produk yang dilampirkan atau produk sudah tidak tersedia.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Isi laporan --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-800">Isi Laporan</h2>

                <div class="mt-4">
                    <p class="text-xs text-slate-500">Kategori Laporan</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $reasonLabels[$report->reason] ?? ucfirst(str_replace('_', ' ', $report->reason)) }}
                    </p>
                </div>

                <div class="mt-5 border-t border-slate-100 pt-4">
                    <p class="text-xs text-slate-500">Deskripsi</p>
                    <p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-700">{{ $report->description ?: 'Tidak ada deskripsi.' }}</p>
                </div>
            </div>

            {{-- Catatan admin --}}
            @if ($report->admin_note)
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="font-semibold text-slate-800">Catatan Admin</h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-700">
                        {{ $report->admin_note }}
                    </p>
                    <p class="mt-3 text-xs text-slate-400">
                        Ditangani oleh {{ $report->handler?->name ?? 'Admin tidak tersedia' }}
                    </p>
                </div>
            @endif
        </div>

        {{-- Panel tindakan --}}
        <div class="space-y-6">

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-800">Informasi Penanganan</h2>

                <div class="mt-4 space-y-4">
                    <div>
                        <p class="text-xs text-slate-500">Status Saat Ini</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $statusLabels[$report->status] ?? ucfirst($report->status) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Admin Penanggung Jawab</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $report->handler?->name ?? 'Belum ditangani' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Terakhir Diperbarui</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $report->updated_at?->format('d M Y, H:i') ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

            @if (!$isClosed)
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="font-semibold text-slate-800">Tindakan Admin</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Pilih tindakan sesuai hasil pemeriksaan laporan.
                    </p>

                    {{-- Mulai / lanjut pemeriksaan --}}
                    @if ($report->status === 'pending')
                        <form method="POST"
                              action="{{ route('admin.reports.update', $report->id) }}"
                              class="mt-5">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="reviewed">

                            <button type="submit"
                                    onclick="return confirm('Tandai laporan ini sedang ditinjau?')"
                                    class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                                Mulai Pemeriksaan
                            </button>
                        </form>
                    @endif

                    {{-- Selesaikan laporan --}}
                    <form method="POST"
                          action="{{ route('admin.reports.update', $report->id) }}"
                          class="mt-5 space-y-3">
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="resolved">

                        <div>
                            <label for="resolved_note" class="mb-1 block text-sm font-medium text-slate-700">
                                Catatan Penyelesaian
                            </label>
                            <textarea
                                name="admin_note"
                                id="resolved_note"
                                rows="4"
                                required
                                minlength="5"
                                maxlength="1000"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                                placeholder="Jelaskan tindakan yang telah dilakukan..."
                            >{{ old('admin_note', $report->admin_note) }}</textarea>
                        </div>

                        <button type="submit"
                                onclick="return confirm('Tandai laporan ini selesai ditangani?')"
                                class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                            Selesaikan Laporan
                        </button>
                    </form>

                    {{-- Tolak laporan --}}
                    <form method="POST"
                          action="{{ route('admin.reports.update', $report->id) }}"
                          class="mt-6 space-y-3 border-t border-slate-100 pt-5">
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="dismissed">

                        <div>
                            <label for="dismissed_note" class="mb-1 block text-sm font-medium text-slate-700">
                                Alasan Penolakan
                            </label>
                            <textarea
                                name="admin_note"
                                id="dismissed_note"
                                rows="4"
                                required
                                minlength="5"
                                maxlength="1000"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-100"
                                placeholder="Jelaskan alasan laporan ditolak..."
                            ></textarea>
                        </div>

                        <button type="submit"
                                onclick="return confirm('Tolak laporan ini? Status laporan akan ditutup.')"
                                class="w-full rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
                            Tolak Laporan
                        </button>
                    </form>
                </div>
            @else
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <h2 class="font-semibold text-slate-800">Laporan Telah Ditutup</h2>
                    <p class="mt-2 text-sm text-slate-600">
                        Laporan ini sudah memiliki keputusan akhir dan tidak dapat diubah kembali.
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
