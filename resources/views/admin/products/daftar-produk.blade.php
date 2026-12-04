@extends('layouts.admin')

@section('title', 'Manajemen Produk')

@section('content')

@php
    $statusStyles = [
        'draft'    => 'pg-pill-draft',
        'active'   => 'pg-pill-active',
        'inactive' => 'pg-pill-inactive',
        'banned'   => 'pg-pill-banned',
    ];

    $statusLabels = [
        'draft'    => 'Draft',
        'active'   => 'Aktif',
        'inactive' => 'Nonaktif',
        'banned'   => 'Diblokir',
    ];

    $ic = [
        'cube'   => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        'draft'  => 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10',
        'ok'     => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'pause'  => 'M14.25 9v6m-4.5 0V9M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'ban'    => 'M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636',
        'search' => 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z',
        'eye'    => 'M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z',
        'x'      => 'M6 18L18 6M6 6l12 12',
        'check'  => 'M4.5 12.75l6 6 9-13.5',
        'image'  => 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.41a2.25 2.25 0 013.182 0l2.909 2.91m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z',
        'store'  => 'M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72',
    ];

    $currentStatus = request('status');

    $cards = [
        ['key' => '',         'label' => 'Semua Produk', 'value' => $statistics['total'],    'hint' => 'Total produk terdaftar',  'icon' => 'cube',  'c' => '#B84A62', 'b' => '#FBEFF2'],
        ['key' => 'draft',    'label' => 'Draft',        'value' => $statistics['draft'],    'hint' => 'Belum dipublikasikan',    'icon' => 'draft', 'c' => '#B45309', 'b' => '#FEF3C7'],
        ['key' => 'active',   'label' => 'Aktif',        'value' => $statistics['active'],   'hint' => 'Produk tersedia',        'icon' => 'ok',    'c' => '#15803D', 'b' => '#E3F6EA'],
        ['key' => 'inactive', 'label' => 'Nonaktif',     'value' => $statistics['inactive'], 'hint' => 'Tidak ditampilkan',      'icon' => 'pause', 'c' => '#6B7280', 'b' => '#EEEBED'],
        ['key' => 'banned',   'label' => 'Diblokir',     'value' => $statistics['banned'],   'hint' => 'Produk diblokir admin',  'icon' => 'ban',   'c' => '#B3282E', 'b' => '#FDECEC'],
    ];

    $keep = array_filter([
        'search'      => request('search'),
        'category_id' => request('category_id'),
    ]);
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
.pg {
    --rw: #B84A62; --rw-d: #A03C53; --rw-soft: #FBEFF2; --rw-line: #F1D3DA;
    --ink: #1F2530; --mut: #6B7280; --line: #EDE6E8; --bg: #FAF7F8;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    color: var(--ink); -webkit-font-smoothing: antialiased;
}
.pg, .pg *, .pg *::before, .pg *::after { box-sizing: border-box; }
.pg a { text-decoration: none; color: inherit; }
.pg h1, .pg h2, .pg p { margin: 0; }
.pg svg { display: block; }

.pg-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 22px; border: 0; border-radius: 11px; cursor: pointer; font: inherit; font-size: .88rem; font-weight: 700; color: #fff !important; background: var(--rw); transition: background .15s, transform .15s, box-shadow .15s; }
.pg-btn:hover { background: var(--rw-d); transform: translateY(-1px); box-shadow: 0 12px 20px -14px rgba(184,74,98,.95); }
.pg-btn:focus-visible { outline: 3px solid var(--rw-line); outline-offset: 2px; }
.pg-btn svg { width: 18px; height: 18px; }
.pg-btn-line { color: var(--mut) !important; background: #fff; border: 1.5px solid var(--line); }
.pg-btn-line:hover { color: var(--rw-d) !important; background: var(--rw-soft); border-color: var(--rw-line); box-shadow: none; }

.pg-head { margin-bottom: 24px; }
.pg-head h1 { font-family: 'Lora', Georgia, serif; font-size: clamp(1.5rem, 3vw, 1.95rem); font-weight: 700; letter-spacing: -0.01em; }
.pg-head p { margin-top: 6px; font-size: .9rem; color: var(--mut); }

.pg-alert { position: relative; display: flex; gap: 12px; margin-bottom: 16px; padding: 14px 44px 14px 16px; border-radius: 13px; font-size: .86rem; line-height: 1.6; border: 1px solid; }
.pg-alert-ico { width: 22px; height: 22px; flex-shrink: 0; display: grid; place-items: center; border-radius: 50%; color: #fff; }
.pg-alert-ico svg { width: 12px; height: 12px; }
.pg-alert-ok { color: #15703A; background: #EEF9F2; border-color: #CDEBD8; } .pg-alert-ok .pg-alert-ico { background: #1F9D55; }
.pg-alert-err { color: #A32A30; background: #FEF1F1; border-color: #F6CFD1; } .pg-alert-err .pg-alert-ico { background: #D43F44; }
.pg-alert-x { position: absolute; top: 10px; right: 10px; width: 28px; height: 28px; display: grid; place-items: center; border: 0; border-radius: 8px; cursor: pointer; color: inherit; background: transparent; opacity: .6; transition: all .15s; }
.pg-alert-x:hover { opacity: 1; background: rgba(0,0,0,.05); }
.pg-alert-x svg { width: 16px; height: 16px; }

/* statistik */
.pg-stats { display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px; margin-bottom: 22px; }
.pg-stat { position: relative; display: block; padding: 18px; border: 1.5px solid var(--line); border-radius: 16px; background: #fff; transition: transform .2s, box-shadow .2s, border-color .2s; }
.pg-stat:hover { transform: translateY(-3px); box-shadow: 0 18px 28px -22px rgba(80,40,60,.45); }
.pg-stat.on { border-color: var(--c); box-shadow: 0 0 0 3px var(--b); }
.pg-stat-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.pg-stat-top span { font-size: .8rem; font-weight: 600; color: var(--mut); }
.pg-stat-ico { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 12px; color: var(--c); background: var(--b); }
.pg-stat-ico svg { width: 20px; height: 20px; }
.pg-stat strong { display: block; margin-top: 12px; font-family: 'Lora', Georgia, serif; font-size: 1.8rem; font-weight: 700; line-height: 1; }
.pg-stat small { display: block; margin-top: 8px; font-size: .72rem; color: #9CA3AF; }

/* kartu */
.pg-card { margin-bottom: 22px; border: 1px solid var(--line); border-radius: 18px; background: #fff; overflow: hidden; }
.pg-filter { padding: 22px 24px; }
.pg-filter-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 16px; }
.pg-field label { display: block; margin-bottom: 8px; font-size: .78rem; font-weight: 700; color: #374151; }
.pg-input-wrap { position: relative; }
.pg-input-wrap svg { position: absolute; left: 14px; top: 50%; width: 18px; height: 18px; margin-top: -9px; color: #9CA3AF; pointer-events: none; }
.pg-input, .pg-select { width: 100%; height: 48px; padding: 0 16px; border: 1.5px solid var(--line); border-radius: 12px; outline: 0; font: inherit; font-size: .88rem; color: var(--ink); background: #FCFCFD; transition: border-color .15s, box-shadow .15s, background .15s; }
.pg-input-wrap .pg-input { padding-left: 42px; }
.pg-select { appearance: none; padding-right: 40px; cursor: pointer; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M19.5 8.25l-7.5 7.5-7.5-7.5'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; background-size: 18px; }
.pg-input::placeholder { color: #B0B4BD; }
.pg-input:focus, .pg-select:focus { border-color: var(--rw); background: #fff; box-shadow: 0 0 0 4px var(--rw-soft); }
.pg-filter-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }

.pg-card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding: 20px 24px; border-bottom: 1px solid var(--line); }
.pg-card-head h2 { font-family: 'Lora', Georgia, serif; font-size: 1.15rem; font-weight: 700; }
.pg-card-head p { margin-top: 4px; font-size: .8rem; color: var(--mut); }

/* tabel */
.pg-scroll { overflow-x: auto; }
.pg-table { width: 100%; min-width: 940px; border-collapse: collapse; text-align: left; font-size: .88rem; }
.pg-table thead th { padding: 14px 22px; font-size: .7rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; color: #8B8186; background: var(--bg); border-bottom: 1px solid var(--line); white-space: nowrap; }
.pg-table tbody td { padding: 16px 22px; vertical-align: middle; border-bottom: 1px solid #F3EEF0; }
.pg-table tbody tr { transition: background .15s; }
.pg-table tbody tr:hover { background: #FDF9FA; }
.pg-c { text-align: center; }

.pg-prod { display: flex; align-items: center; gap: 14px; }
.pg-thumb { width: 58px; height: 76px; flex-shrink: 0; display: grid; place-items: center; overflow: hidden; border-radius: 10px; color: #C3BAC0; background: #F4F0F2; border: 1px solid var(--line); }
.pg-thumb img { width: 100%; height: 100%; object-fit: contain; padding: 3px; }
.pg-thumb svg { width: 24px; height: 24px; }
.pg-prod strong { display: block; max-width: 280px; font-size: .9rem; font-weight: 700; line-height: 1.4; }
.pg-slug { display: inline-block; margin-top: 4px; padding: 2px 8px; border-radius: 6px; font-size: .7rem; font-weight: 600; color: var(--mut); background: #F4F0F2; max-width: 280px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

.pg-seller strong { display: flex; align-items: center; gap: 7px; font-size: .86rem; font-weight: 700; }
.pg-seller strong svg { width: 15px; height: 15px; color: var(--rw); flex-shrink: 0; }
.pg-seller span { display: block; margin-top: 3px; padding-left: 22px; font-size: .76rem; color: var(--mut); }

.pg-cat { display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: .78rem; font-weight: 600; color: var(--rw-d); background: var(--rw-soft); border: 1px solid var(--rw-line); }
.pg-cat-none { color: var(--mut); background: #F4F0F2; border-color: transparent; }
.pg-price { font-weight: 800; white-space: nowrap; }
.pg-stock { display: inline-flex; align-items: center; gap: 7px; font-weight: 700; }
.pg-stock::before { content: ""; width: 8px; height: 8px; border-radius: 50%; background: #16A34A; }
.pg-stock.low::before { background: #F59E0B; } .pg-stock.out::before { background: #DC2626; }

.pg-pill { display: inline-flex; align-items: center; gap: 7px; padding: 6px 13px; border-radius: 999px; font-size: .76rem; font-weight: 700; white-space: nowrap; }
.pg-pill::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
.pg-pill-draft { color: #92400E; background: #FEF3C7; } .pg-pill-active { color: #15703A; background: #E3F6EA; }
.pg-pill-inactive { color: #6B7280; background: #EEEBED; } .pg-pill-banned { color: #B3282E; background: #FDECEC; }

.pg-op { display: inline-flex; align-items: center; gap: 7px; padding: 9px 15px; border-radius: 10px; font-size: .78rem; font-weight: 700; color: var(--rw-d); background: var(--rw-soft); transition: all .15s; }
.pg-op svg { width: 16px; height: 16px; }
.pg-op:hover { color: #fff; background: var(--rw); }

.pg-empty { padding: 60px 24px !important; text-align: center; }
.pg-empty-ico { width: 64px; height: 64px; display: grid; place-items: center; margin: 0 auto; border-radius: 20px; color: var(--rw); background: var(--rw-soft); }
.pg-empty-ico svg { width: 30px; height: 30px; }
.pg-empty strong { display: block; margin-top: 16px; font-size: 1rem; }
.pg-empty p { margin-top: 6px; font-size: .86rem; color: var(--mut); }

.pg-foot { padding: 16px 24px; border-top: 1px solid var(--line); }
.pg-foot:empty { display: none; }

@@media (max-width: 1180px) { .pg-stats { grid-template-columns: repeat(3, 1fr); } }
@@media (max-width: 860px) { .pg-filter-grid { grid-template-columns: 1fr; } .pg-stats { grid-template-columns: repeat(2, 1fr); } }
@@media (max-width: 520px) { .pg-stats { grid-template-columns: 1fr; gap: 12px; } .pg-filter { padding: 18px; } .pg-filter-actions .pg-btn { flex: 1; } }
@@media (prefers-reduced-motion: reduce) { .pg-stat, .pg-btn { transition: none; } }
</style>

<div class="pg">

    {{-- ================= HEADER ================= --}}
    <div class="pg-head">
        <h1>Manajemen Produk</h1>
        <p>Kelola dan pantau seluruh produk yang ditambahkan oleh penjual.</p>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    @if(session('success'))
        <div class="pg-alert pg-alert-ok" role="status">
            <span class="pg-alert-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['check'] }}"/></svg></span>
            <div>{{ session('success') }}</div>
            <button type="button" class="pg-alert-x" onclick="this.parentElement.remove()" aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['x'] }}"/></svg></button>
        </div>
    @endif

    @if($errors->any())
        <div class="pg-alert pg-alert-err" role="alert">
            <span class="pg-alert-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 7v6m0 4h.01"/></svg></span>
            <div>{{ $errors->first() }}</div>
            <button type="button" class="pg-alert-x" onclick="this.parentElement.remove()" aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['x'] }}"/></svg></button>
        </div>
    @endif

    {{-- ================= STATISTIK ================= --}}
    <div class="pg-stats">
        @foreach($cards as $card)
            @php
                $isOn = ($card['key'] === '' && !$currentStatus) || ($card['key'] !== '' && $currentStatus === $card['key']);
                $link = route('admin.products.index', $card['key'] === '' ? $keep : array_merge($keep, ['status' => $card['key']]));
            @endphp

            <a href="{{ $link }}" class="pg-stat {{ $isOn ? 'on' : '' }}" style="--c: {{ $card['c'] }}; --b: {{ $card['b'] }}">
                <div class="pg-stat-top">
                    <span>{{ $card['label'] }}</span>
                    <span class="pg-stat-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic[$card['icon']] }}"/></svg></span>
                </div>
                <strong>{{ number_format($card['value']) }}</strong>
                <small>{{ $card['hint'] }}</small>
            </a>
        @endforeach
    </div>

    {{-- ================= FILTER ================= --}}
    <div class="pg-card pg-filter">
        <form action="{{ route('admin.products.index') }}" method="GET">
            <div class="pg-filter-grid">

                <div class="pg-field">
                    <label for="f_search">Cari Produk</label>
                    <div class="pg-input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['search'] }}"/></svg>
                        <input id="f_search" type="text" name="search" value="{{ request('search') }}" placeholder="Nama produk, toko, atau penjual..." class="pg-input">
                    </div>
                </div>

                <div class="pg-field">
                    <label for="f_status">Status Produk</label>
                    <select id="f_status" name="status" class="pg-select">
                        <option value="">Semua Status</option>
                        <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                        <option value="active" @selected(request('status') === 'active')>Aktif</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                        <option value="banned" @selected(request('status') === 'banned')>Diblokir</option>
                    </select>
                </div>

                <div class="pg-field">
                    <label for="f_cat">Kategori</label>
                    <select id="f_cat" name="category_id" class="pg-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="pg-filter-actions">
                <button type="submit" class="pg-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['search'] }}"/></svg>
                    Cari Produk
                </button>

                <a href="{{ route('admin.products.index') }}" class="pg-btn pg-btn-line">Reset Filter</a>
            </div>
        </form>
    </div>

    {{-- ================= TABEL ================= --}}
    <div class="pg-card">
        <div class="pg-card-head">
            <div>
                <h2>Daftar Produk</h2>
                <p>
                    Menampilkan {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}
                    dari {{ $products->total() }} produk
                </p>
            </div>
        </div>

        <div class="pg-scroll">
            <table class="pg-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Penjual</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="pg-c">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        @php $stock = (int) $product->stock; @endphp

                        <tr>
                            <td>
                                <div class="pg-prod">
                                    <div class="pg-thumb">
                                        @if($product->primaryImage)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->primaryImage->image_path) }}"
                                                 alt="{{ $product->name }}" loading="lazy">
                                        @else
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['image'] }}"/></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <strong>{{ $product->name }}</strong>
                                        <span class="pg-slug">{{ $product->slug }}</span>
                                    </div>
                                </div>
                            </td>

                            <td class="pg-seller">
                                <strong>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['store'] }}"/></svg>
                                    {{ $product->sellerProfile?->store_name ?? 'Toko tidak tersedia' }}
                                </strong>
                                <span>{{ $product->sellerProfile?->user?->name ?? '-' }}</span>
                            </td>

                            <td>
                                @if($product->category)
                                    <span class="pg-cat">{{ $product->category->name }}</span>
                                @else
                                    <span class="pg-cat pg-cat-none">-</span>
                                @endif
                            </td>

                            <td class="pg-price">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</td>

                            <td>
                                <span class="pg-stock {{ $stock <= 0 ? 'out' : ($stock <= 3 ? 'low' : '') }}">{{ number_format($stock) }}</span>
                            </td>

                            <td>
                                <span class="pg-pill {{ $statusStyles[$product->status] ?? 'pg-pill-inactive' }}">
                                    {{ $statusLabels[$product->status] ?? ucfirst($product->status) }}
                                </span>
                            </td>

                            <td class="pg-c">
                                <a href="{{ route('admin.products.show', $product) }}" class="pg-op">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['eye'] }}"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="pg-empty">
                                <div class="pg-empty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['cube'] }}"/></svg></div>
                                <strong>Produk tidak ditemukan</strong>
                                <p>Coba ubah kata kunci atau filter pencarian.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pg-foot">{{ $products->withQueryString()->links() }}</div>
    </div>

</div>

@endsection