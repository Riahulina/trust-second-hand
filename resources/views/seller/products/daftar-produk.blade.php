@extends('layouts.seller')

@section('title', 'Manajemen Produk')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Lora:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    .tm-seller-page { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
    .tm-serif-title { font-family: 'Lora', Georgia, serif; }
</style>

<div class="tm-seller-page mx-auto max-w-7xl space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 rounded-2xl border border-rose-100 bg-gradient-to-r from-[#fff5f6] via-[#fff9fa] to-white p-6 shadow-xs sm:flex-row sm:items-center">
        <div>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200/70 bg-white px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#d92638]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#d92638]"></span>
                Seller Center
            </span>
            <h1 class="tm-serif-title mt-2.5 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Manajemen Produk
            </h1>
            <p class="mt-1 text-sm text-slate-500">Kelola stok, harga, dan status penayangan seluruh produk tokomu.</p>
        </div>

        <a href="{{ route('seller.products.create') }}"
           class="group inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#e11d48] to-[#be123c] px-5 py-3 text-sm font-bold text-white shadow-md shadow-rose-500/20 transition-all duration-200 hover:-translate-y-0.5 hover:from-[#be123c] hover:to-[#9f1239] hover:shadow-lg hover:shadow-rose-500/30 active:scale-95">
            <svg class="h-5 w-5 transition-transform duration-200 group-hover:rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            <span>Tambah Produk</span>
        </a>
    </div>

    {{-- ALERT NOTIFIKASI --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/90 px-4 py-3.5 text-sm font-medium text-emerald-800 shadow-xs">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500 text-xs text-white">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50/90 px-4 py-3.5 text-sm font-medium text-rose-800 shadow-xs">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#d92638] text-xs text-white">!</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- KARTU STATISTIK --}}
    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
        @php
            $currentStatus = request('status', '');
            $cards = [
                ['label' => 'Semua Produk', 'value' => $statistics['all'],      'status' => '',         'dot' => 'bg-[#d92638]'],
                ['label' => 'Draft',        'value' => $statistics['draft'],    'status' => 'draft',    'dot' => 'bg-amber-500'],
                ['label' => 'Aktif',        'value' => $statistics['active'],   'status' => 'active',   'dot' => 'bg-emerald-500'],
                ['label' => 'Nonaktif',     'value' => $statistics['inactive'], 'status' => 'inactive', 'dot' => 'bg-slate-400'],
            ];
        @endphp

        @foreach($cards as $card)
            @php $isCardActive = $currentStatus === $card['status']; @endphp
            <a href="{{ route('seller.products.index', array_filter(['status' => $card['status']])) }}"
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

    {{-- TABEL & FILTER --}}
    <div class="overflow-hidden rounded-2xl border border-rose-100 bg-white shadow-xs">
        <div class="border-b border-rose-100/80 bg-[#fff9fa]/70 p-5">
            <form method="GET" action="{{ route('seller.products.index') }}"
                  class="flex flex-col gap-3 md:flex-row">
                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama produk..."
                           class="w-full rounded-xl border border-rose-100 bg-white py-3 pr-4 pl-11 text-sm text-slate-800 outline-none transition focus:border-[#d92638] focus:ring-2 focus:ring-rose-100">
                </div>

                <select name="status"
                        class="rounded-xl border border-rose-100 bg-white px-4 py-3 text-sm font-medium text-slate-700 outline-none transition focus:border-[#d92638] focus:ring-2 focus:ring-rose-100">
                    <option value="">Semua Status</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                    <option value="active" @selected(request('status') === 'active')>Aktif</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                </select>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#d92638] px-6 py-3 text-sm font-bold text-white shadow-xs transition hover:bg-[#b91c2c] active:scale-95">
                    <span>Cari</span>
                </button>

                @if(request('search') || request('status'))
                    <a href="{{ route('seller.products.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-rose-100 bg-white px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-[#fff5f6] hover:text-[#d92638]">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead class="border-b border-rose-100 bg-[#fff5f6]/80 text-xs font-bold uppercase tracking-wider text-rose-900/70">
                    <tr>
                        <th class="px-5 py-4">Produk</th>
                        <th class="px-5 py-4">Kategori</th>
                        <th class="px-5 py-4">Harga</th>
                        <th class="px-5 py-4">Stok</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse($products as $product)
                        @php
                            $statusStyles = [
                                'draft'    => 'border border-amber-200/80 bg-amber-50 text-amber-700',
                                'active'   => 'border border-emerald-200/80 bg-emerald-50 text-emerald-700',
                                'inactive' => 'border border-slate-200 bg-slate-100 text-slate-600',
                                'banned'   => 'border border-rose-200 bg-rose-50 text-[#d92638]',
                            ];

                            $statusLabels = [
                                'draft'    => 'Menunggu Pemeriksaan',
                                'active'   => 'Aktif',
                                'inactive' => 'Nonaktif',
                                'banned'   => 'Diblokir',
                            ];
                        @endphp

                        <tr class="transition-colors hover:bg-[#fff9fa]">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3.5">
                                    @if($product->primaryImage)
                                        <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                             alt="{{ $product->name }}"
                                             class="h-14 w-14 rounded-xl border border-rose-100 object-cover shadow-2xs">
                                    @else
                                        <div class="flex h-14 w-14 items-center justify-center rounded-xl border border-rose-100 bg-[#fff5f6] text-xl">📦</div>
                                    @endif

                                    <div>
                                        <p class="font-bold text-slate-800">{{ $product->name }}</p>
                                        <p class="mt-0.5 text-xs font-medium text-slate-400">ID Produk: #{{ $product->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-lg bg-slate-100/80 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                    {{ $product->category?->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-bold text-slate-800">
                                Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 font-semibold text-slate-600">
                                {{ $product->stock }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ $statusStyles[$product->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $statusLabels[$product->status] ?? ucfirst($product->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('seller.products.edit', $product->id) }}"
                                       class="rounded-xl border border-rose-200 bg-[#fff5f6] px-3.5 py-2 text-xs font-bold text-[#d92638] transition hover:bg-[#d92638] hover:text-white">
                                        Edit
                                    </a>

                                    <form action="{{ route('seller.products.destroy', $product->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-600 transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-rose-100 bg-[#fff5f6] text-3xl">📦</div>
                                <p class="mt-4 text-base font-bold text-slate-800">Belum ada produk</p>
                                <p class="mt-1 text-sm text-slate-500">Tambahkan produk pertama untuk mulai mengelola katalog tokomu.</p>
                                <a href="{{ route('seller.products.create') }}"
                                   class="mt-5 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#e11d48] to-[#be123c] px-5 py-2.5 text-sm font-bold text-white shadow-sm shadow-rose-500/20 transition hover:from-[#be123c] hover:to-[#9f1239]">
                                    <span>+ Tambah Produk</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="border-t border-rose-100 bg-[#fff9fa]/50 px-5 py-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection