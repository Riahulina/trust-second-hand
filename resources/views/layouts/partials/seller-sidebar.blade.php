@php
    $menu = [
        'Menu Utama' => [
            ['label' => 'Dashboard',      'route' => 'dashboard',                'active' => 'dashboard',              'icon' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z'],
            ['label' => 'Produk Saya',    'route' => 'seller.products.index',    'active' => 'seller.products.index',  'icon' => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9'],
            ['label' => 'Tambah Produk',  'route' => 'seller.products.create',   'active' => 'seller.products.create', 'icon' => 'M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z'],
        ],
        'Transaksi' => [
            ['label' => 'Pesanan Masuk',  'route' => 'seller.orders.index',      'active' => 'seller.orders.*',        'icon' => 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z'],
            ['label' => 'Pengiriman',     'route' => 'seller.shipments.index',   'active' => 'seller.shipments.*',     'icon' => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12'],
        ],
        'Pengelolaan Toko' => [
            ['label' => 'Informasi Verifikasi',      'route' => 'seller.verification.show',   'active' => 'seller.verification.*',   'icon' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z'],
            ['label' => 'Profil Toko',          'route' => 'seller.profile.edit',        'active' => 'seller.profile.*',        'icon' => 'M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z'],
            ['label' => 'Keuangan & Pencairan', 'route' => 'seller.payouts.index',       'active' => 'seller.payouts.*',        'icon' => 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z'],
            ['label' => 'Rekening Bank',        'route' => 'seller.bank-accounts.index', 'active' => 'seller.bank-accounts.*',  'icon' => 'M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 12.75h.008v.008H12v-.008z'],
        ],
    ];

    $sellerUser = auth()->user();
    $sellerInitial = strtoupper(substr($sellerUser->name ?? 'S', 0, 1));
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .tm-seller-sidebar {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    }

    .tm-seller-sidebar::-webkit-scrollbar {
        width: 5px;
    }
    .tm-seller-sidebar::-webkit-scrollbar-track {
        background: transparent;
    }
    .tm-seller-sidebar::-webkit-scrollbar-thumb {
        background: #fecdd3;
        border-radius: 99px;
    }
    .tm-seller-sidebar::-webkit-scrollbar-thumb:hover {
        background: #fda4af;
    }
</style>

<aside
    class="tm-seller-sidebar fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-rose-100 bg-gradient-to-b from-white via-white to-[#fff9fa] shadow-[4px_0_24px_rgba(217,38,56,0.03)] transition-transform duration-300 lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>

    {{-- LOGO BRAND (Senada dengan TrustMarket Buyer) --}}
    <div class="flex h-[72px] shrink-0 items-center justify-between border-b border-rose-100/80 px-5">
        <a href="{{ route('dashboard') }}" class="group flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#e11d48] to-[#b91c2c] text-white shadow-md shadow-rose-500/25 transition-transform duration-200 group-hover:scale-105">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                </svg>
            </span>
            <div class="flex flex-col">
                <span class="text-[17px] font-extrabold tracking-tight text-slate-900">
                    TRUST<span class="text-[#d92638]">MARKET</span>
                </span>
                <span class="text-[10px] font-semibold uppercase tracking-widest text-rose-500/80">
                    Seller Center
                </span>
            </div>
        </a>

        <button
            type="button"
            @click="sidebarOpen = false"
            class="rounded-xl p-2 text-slate-400 transition-colors hover:bg-rose-50 hover:text-[#d92638] lg:hidden"
            aria-label="Tutup menu"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- KARTU PROFIL PENJUAL (Menambah kesan modern & informatif) --}}
    <div class="px-4 pt-4">
        <div class="flex items-center gap-3 rounded-2xl border border-rose-100 bg-[#fff5f6] p-3 shadow-xs">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#e11d48] to-[#be123c] text-sm font-bold text-white shadow-sm shadow-rose-500/20">
                {{ $sellerInitial }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-bold text-slate-800">
                    {{ $sellerUser->name ?? 'Penjual' }}
                </p>
                <div class="mt-0.5 flex items-center gap-1.5">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    <span class="truncate text-xs font-medium text-slate-500">
                        Panel Penjual
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- NAVIGASI --}}
    <nav class="seller-sidebar-nav flex-1 overflow-y-auto px-3.5 py-5">
        @foreach ($menu as $group => $items)
            <p class="{{ $loop->first ? '' : 'mt-6' }} mb-2 px-3 text-[11px] font-bold uppercase tracking-wider text-rose-400/90">
                {{ $group }}
            </p>

            <div class="space-y-1">
                @foreach ($items as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp

                    <a
                        href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
                        @click="sidebarOpen = false"
                        @if ($isActive) aria-current="page" @endif
                        class="group relative flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition-all duration-200
                        {{ $isActive
                            ? 'border border-rose-200/80 bg-gradient-to-r from-[#fff1f2] to-[#ffe4e6]/70 font-bold text-[#d92638] shadow-xs'
                            : 'border border-transparent font-medium text-slate-600 hover:translate-x-1 hover:bg-[#fff5f6] hover:text-[#d92638]' }}"
                    >
                        @if ($isActive)
                            <span class="absolute inset-y-2 left-0 w-1 rounded-r-full bg-[#d92638]"></span>
                        @endif

                        <svg
                            class="h-5 w-5 shrink-0 transition-colors duration-200 {{ $isActive ? 'text-[#d92638]' : 'text-slate-400 group-hover:text-[#d92638]' }}"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="{{ $isActive ? '2' : '1.7' }}"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                        </svg>

                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    {{-- BAWAH --}}
    <div class="border-t border-rose-100/80 bg-white/80 p-3.5">
        <a
            href="{{ route('landing') }}"
            class="group flex items-center gap-3 rounded-xl border border-rose-100 bg-[#fff9fa] px-3.5 py-2.5 text-sm font-semibold text-slate-600 transition-all duration-200 hover:border-rose-200 hover:bg-[#fff1f2] hover:text-[#d92638]"
        >
            <svg class="h-5 w-5 text-rose-400 transition-transform duration-200 group-hover:-translate-x-0.5 group-hover:text-[#d92638]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
            </svg>
            <span>Kembali ke Beranda</span>
        </a>
    </div>

</aside>