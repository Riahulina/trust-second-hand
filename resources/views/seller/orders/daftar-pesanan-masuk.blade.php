@extends('layouts.seller')

@section('title', 'Pesanan Masuk')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Lora:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    .tm-seller-page { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
    .tm-serif-title { font-family: 'Lora', Georgia, serif; }
</style>

<div class="tm-seller-page mx-auto max-w-7xl space-y-6">

    {{-- HEADER --}}
    <div class="rounded-2xl border border-rose-100 bg-gradient-to-r from-[#fff5f6] via-[#fff9fa] to-white p-6 shadow-xs">
        <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200/70 bg-white px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#d92638]">
            <span class="h-1.5 w-1.5 rounded-full bg-[#d92638]"></span>
            Seller Center
        </span>
        <h1 class="tm-serif-title mt-2.5 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
            Pesanan Masuk
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Pantau pesanan masuk, siapkan pengiriman, dan kelola transaksi pembeli di tokomu.
        </p>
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

    {{-- KARTU STATISTIK (Interaktif sebagai Filter Cepat) --}}
    <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">
        @php
            $currentStatus = request('status', '');
            $statCards = [
                ['label' => 'Semua Pesanan',     'value' => $statistics['all'],        'status' => '',           'dot' => 'bg-[#d92638]'],
                ['label' => 'Perlu Diproses', 'value' => $statistics['paid'],       'status' => 'paid',       'dot' => 'bg-amber-500'],
                ['label' => 'Diproses',          'value' => $statistics['processing'], 'status' => 'processing', 'dot' => 'bg-indigo-500'],
                ['label' => 'Dikirim',           'value' => $statistics['shipped'],    'status' => 'shipped',    'dot' => 'bg-sky-500'],
                ['label' => 'Telah Diterima',   'value' => $statistics['delivered'],  'status' => 'delivered',  'dot' => 'bg-teal-500'],
                ['label' => 'Selesai',           'value' => $statistics['completed'],  'status' => 'completed',  'dot' => 'bg-emerald-500'],
            ];
        @endphp

        @foreach($statCards as $card)
            @php $isCardActive = $currentStatus === $card['status']; @endphp
            <a href="{{ route('seller.orders.index', array_filter(['status' => $card['status']])) }}"
               class="group relative overflow-hidden rounded-2xl border p-4 transition-all duration-200 hover:-translate-y-0.5
               {{ $isCardActive
                    ? 'border-[#d92638] bg-[#fff5f6] shadow-sm shadow-rose-500/10'
                    : 'border-rose-100 bg-white shadow-xs hover:border-rose-200 hover:shadow-md' }}">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold {{ $isCardActive ? 'text-[#d92638]' : 'text-slate-500 group-hover:text-slate-700' }}">
                        {{ $card['label'] }}
                    </p>
                    <span class="h-2 w-2 rounded-full {{ $card['dot'] }}"></span>
                </div>
                <p class="mt-2.5 text-2xl font-extrabold tracking-tight {{ $isCardActive ? 'text-[#d92638]' : 'text-slate-800' }}">
                    {{ $card['value'] }}
                </p>
            </a>
        @endforeach
    </div>

    {{-- TABEL & FILTER PESANAN --}}
    <div class="overflow-hidden rounded-2xl border border-rose-100 bg-white shadow-xs">

        <form method="GET" action="{{ route('seller.orders.index') }}"
              class="flex flex-col gap-3 border-b border-rose-100/80 bg-[#fff9fa]/70 p-5 sm:flex-row">

            <div class="relative min-w-0 flex-1">
                <svg class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nomor invoice atau nama pembeli..."
                       class="w-full rounded-xl border border-rose-100 bg-white py-3 pr-4 pl-11 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:ring-2 focus:ring-rose-100">
            </div>

            <select name="status"
                    class="rounded-xl border border-rose-100 bg-white px-4 py-3 text-sm font-medium text-slate-700 outline-none transition focus:border-[#d92638] focus:ring-2 focus:ring-rose-100">
                <option value="">Semua Status</option>
                @foreach([
                    'paid'             => 'Perlu Diproses',
                    'processing'       => 'Diproses',
                    'shipped'          => 'Dikirim',
                    'delivered'        => 'Telah Diterima',
                    'completed'        => 'Selesai',
                    'cancelled'        => 'Dibatalkan',
                    'refund_requested' => 'Permintaan Pengembalian',
                    'refunded'         => 'Dana Dikembalikan',
                ] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-[#e11d48] to-[#be123c] px-6 py-3 text-sm font-bold text-white shadow-xs transition hover:from-[#be123c] hover:to-[#9f1239] active:scale-95">
                Cari
            </button>

            @if(request()->hasAny(['search', 'status']) && (request('search') || request('status')))
                <a href="{{ route('seller.orders.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-4 py-3 text-center text-sm font-bold text-slate-600 transition hover:bg-[#fff5f6] hover:text-[#d92638]">
                    Reset
                </a>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="border-b border-rose-100 bg-[#fff5f6]/80 text-xs font-bold uppercase tracking-wider text-rose-900/70">
                    <tr>
                        <th class="px-5 py-4">Pesanan</th>
                        <th class="px-5 py-4">Pembeli</th>
                        <th class="px-5 py-4">Produk</th>
                        <th class="px-5 py-4">Total</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse($orders as $order)
                        @php
                            $labels = [
                                'paid'             => 'Perlu Diproses',
                                'processing'       => 'Diproses',
                                'shipped'          => 'Dikirim',
                                'delivered'        => 'Telah Diterima',
                                'completed'        => 'Selesai',
                                'cancelled'        => 'Dibatalkan',
                                'refund_requested' => 'Pengembalian',
                                'refunded'         => 'Dana Dikembalikan',
                            ];

                            $statusBadgeStyles = [
                                'paid'             => 'border border-amber-200/80 bg-amber-50 text-amber-700',
                                'processing'       => 'border border-indigo-200/80 bg-indigo-50 text-indigo-700',
                                'shipped'          => 'border border-sky-200/80 bg-sky-50 text-sky-700',
                                'delivered'        => 'border border-teal-200/80 bg-teal-50 text-teal-700',
                                'completed'        => 'border border-emerald-200/80 bg-emerald-50 text-emerald-700',
                                'cancelled'        => 'border border-slate-200 bg-slate-100 text-slate-600',
                                'refund_requested' => 'border border-orange-200/80 bg-orange-50 text-orange-700',
                                'refunded'         => 'border border-rose-200 bg-rose-50 text-[#d92638]',
                            ];
                        @endphp
                        <tr class="transition-colors hover:bg-[#fff9fa]">
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-800">{{ $order->invoice_number }}</p>
                                <p class="mt-0.5 text-xs font-medium text-slate-400">ID #{{ $order->id }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-700">{{ $order->buyer?->name ?? '-' }}</p>
                                <p class="mt-0.5 text-xs text-slate-400">{{ $order->shipping_recipient ?? '-' }} &middot; {{ $order->shipping_phone ?? '-' }}</p>
                                @if ($order->shipping_address)
                                    <p class="mt-0.5 max-w-[220px] text-xs text-slate-400">{{ $order->shipping_address }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="space-y-1.5">
                                    @foreach($order->details as $detail)
                                        <div>
                                            <p class="font-semibold text-slate-800">{{ $detail->product_name }}</p>
                                            <p class="text-xs text-slate-400">
                                                {{ $detail->quantity }} × Rp{{ number_format((float)$detail->price, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-5 py-4 font-extrabold text-slate-800">
                                Rp{{ number_format((float)$order->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ $statusBadgeStyles[$order->status] ?? 'border border-rose-200 bg-rose-50 text-[#d92638]' }}">
                                    {{ $labels[$order->status] ?? ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs font-medium text-slate-500">
                                {{ $order->ordered_at?->format('d M Y, H:i') ?? $order->created_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="px-5 py-4 text-right">
    @if($order->status === 'paid')
        <form method="POST" action="{{ route('seller.orders.process', $order->id) }}">
            @csrf
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-amber-500 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-amber-600">
                Proses Pesanan
            </button>
        </form>
    @elseif($order->status === 'processing')
        <form method="POST" action="{{ route('seller.orders.ship', $order->id) }}" onsubmit="return confirm('Tandai pesanan ini sudah dikirim?')">
            @csrf
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-600 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-sky-700">
                Tandai Dikirim
            </button>
        </form>
    @else
        <span class="text-xs font-medium text-slate-400">-</span>
    @endif
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-rose-100 bg-[#fff5f6] text-3xl">🛍️</div>
                                <p class="mt-4 text-base font-bold text-slate-800">Belum ada pesanan masuk</p>
                                <p class="mt-1 text-sm text-slate-400">Pesanan yang sudah dibayar oleh pembeli akan otomatis tampil di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="border-t border-rose-100 bg-[#fff9fa]/50 p-5">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection