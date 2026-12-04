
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
        'not_as_described' => 'Tidak Sesuai Deskripsi',
        'prohibited_item' => 'Barang Terlarang',
        'harassment' => 'Pelecehan',
        'other' => 'Lainnya',
    ];
@endphp

<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Manajemen Laporan</h1>
        <p class="mt-1 text-sm text-slate-500">
            Periksa laporan pengguna dan produk yang masuk ke TRUSTMARKET.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Laporan</p>
            <p class="mt-2 text-2xl font-bold text-slate-800">
                {{ number_format($statistics['total']) }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Menunggu</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">
                {{ number_format($statistics['pending']) }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Sedang Ditinjau</p>
            <p class="mt-2 text-2xl font-bold text-blue-600">
                {{ number_format($statistics['reviewed']) }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Selesai</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">
                {{ number_format($statistics['resolved']) }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Ditolak</p>
            <p class="mt-2 text-2xl font-bold text-rose-600">
                {{ number_format($statistics['dismissed']) }}
            </p>
        </div>
    </div>

    {{-- Filter --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('admin.reports.index') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div class="md:col-span-2">
                <label for="q" class="mb-1 block text-sm font-medium text-slate-700">
                    Cari Laporan
                </label>
                <input
                    type="text"
                    name="q"
                    id="q"
                    value="{{ request('q') }}"
                    placeholder="Nama pelapor, pengguna, alasan, atau deskripsi..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-slate-700">
                    Status Laporan
                </label>
                <select
                    name="status"
                    id="status"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >
                    <option value="">Semua Status</option>
                    @foreach ($statusLabels as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 md:col-span-3">
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.reports.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel laporan --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-5 py-4">
            <div>
                <h2 class="font-semibold text-slate-800">Daftar Laporan Pengguna</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Laporan pengguna dan produk yang perlu ditangani admin.
                </p>
            </div>
            <span class="text-sm text-slate-500">
                {{ $reports->total() }} laporan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3">Pelapor</th>
                        <th class="px-5 py-3">Dilaporkan</th>
                        <th class="px-5 py-3">Alasan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($reports as $report)
                        <tr class="transition hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $report->reporter?->name ?? 'Pengguna tidak tersedia' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $report->reporter?->email ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-medium text-slate-700">
                                    {{ $report->reportedUser?->name ?? 'Tidak tersedia' }}
                                </p>
                                @if ($report->product)
                                    <p class="mt-1 text-xs text-slate-500">
                                        Produk:
                                        {{ data_get($report->product, 'name') ?? data_get($report->product, 'title') ?? 'Produk #' . $report->product_id }}
                                    </p>
                                @elseif ($report->product_id)
                                    <p class="mt-1 text-xs text-slate-500">
                                        Produk tidak tersedia
                                    </p>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $reasonLabels[$report->reason] ?? ucfirst(str_replace('_', ' ', $report->reason)) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$report->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $statusLabels[$report->status] ?? ucfirst($report->status) }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $report->created_at?->format('d M Y') ?? '-' }}
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $report->created_at?->format('H:i') ?? '' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a href="{{ route('admin.reports.show', $report->id) }}"
                                   class="inline-flex rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-50">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="font-semibold text-slate-700">
                                    Belum ada laporan
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Laporan dari pengguna akan muncul di halaman ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($reports->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $reports->links() }}
            </div>
        @endif
    </div>
</div>
@endsection