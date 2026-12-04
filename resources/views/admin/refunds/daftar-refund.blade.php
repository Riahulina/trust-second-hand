
@extends('layouts.admin')

@section('content')
@php
    $statusLabels = [
        'requested' => 'Menunggu Tanggapan',
        'seller_responded' => 'Sudah Ditanggapi',
        'under_review' => 'Sedang Diperiksa',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'completed' => 'Selesai',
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
        'not_as_described' => 'Tidak sesuai deskripsi',
        'damaged' => 'Barang rusak',
        'wrong_item' => 'Barang tidak sesuai pesanan',
        'other' => 'Alasan lainnya',
    ];
@endphp

<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Manajemen Refund</h1>
        <p class="mt-1 text-sm text-slate-500">
            Kelola dan periksa pengajuan pengembalian dana dari pembeli.
        </p>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Pengajuan</p>
            <p class="mt-2 text-2xl font-bold text-slate-800">
                {{ number_format($statistics['total']) }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Menunggu Tanggapan</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">
                {{ number_format($statistics['requested']) }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Sedang Diperiksa</p>
            <p class="mt-2 text-2xl font-bold text-violet-600">
                {{ number_format($statistics['under_review']) }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Refund Selesai</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">
                {{ number_format($statistics['completed']) }}
            </p>
        </div>
    </div>

    {{-- Filter --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('admin.refunds.index') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">

            <div class="xl:col-span-2">
                <label for="q" class="mb-1 block text-sm font-medium text-slate-700">
                    Cari Pengajuan
                </label>
                <input
                    type="text"
                    name="q"
                    id="q"
                    value="{{ request('q') }}"
                    placeholder="Invoice, nama pembeli, alasan..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-slate-700">
                    Status Refund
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

            <div>
                <label for="from" class="mb-1 block text-sm font-medium text-slate-700">
                    Dari Tanggal
                </label>
                <input
                    type="date"
                    name="from"
                    id="from"
                    value="{{ request('from') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <div>
                <label for="to" class="mb-1 block text-sm font-medium text-slate-700">
                    Sampai Tanggal
                </label>
                <input
                    type="date"
                    name="to"
                    id="to"
                    value="{{ request('to') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <div class="flex flex-wrap items-end gap-2 md:col-span-2 xl:col-span-5">
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.refunds.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Daftar refund --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-5 py-4">
            <div>
                <h2 class="font-semibold text-slate-800">Daftar Pengajuan Refund</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Data pengajuan pengembalian dana pembeli.
                </p>
            </div>
            <span class="text-sm text-slate-500">
                {{ $refunds->total() }} pengajuan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3">Pengajuan</th>
                        <th class="px-5 py-3">Pembeli</th>
                        <th class="px-5 py-3">Alasan</th>
                        <th class="px-5 py-3">Nominal</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($refunds as $refund)
                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $refund->transaction?->invoice_number ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Refund #{{ $refund->id }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-medium text-slate-700">
                                    {{ $refund->buyer?->name ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $reasonLabels[$refund->reason_type] ?? ucfirst($refund->reason_type) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-700">
                                @if ($refund->refund_amount !== null)
                                    Rp{{ number_format((float) $refund->refund_amount, 0, ',', '.') }}
                                @else
                                    <span class="text-slate-400">Belum ditentukan</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$refund->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $statusLabels[$refund->status] ?? ucfirst($refund->status) }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $refund->created_at?->format('d M Y') ?? '-' }}
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $refund->created_at?->format('H:i') ?? '' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a href="{{ route('admin.refunds.show', $refund->id) }}"
                                   class="inline-flex rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-50">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <div class="mx-auto flex max-w-sm flex-col items-center">
                                    <span class="mb-3 text-4xl">↩️</span>
                                    <p class="font-semibold text-slate-700">
                                        Belum ada pengajuan refund
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Pengajuan refund dari pembeli akan muncul di halaman ini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($refunds->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $refunds->links() }}
            </div>
        @endif
    </div>
</div>
@endsection