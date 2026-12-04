@extends('layouts.admin')

@section('title', 'Pengiriman')

@section('content')

@php
    $statusLabels = [
        'pending'    => 'Menunggu',
        'shipped'    => 'Dikirim',
        'in_transit' => 'Dalam Perjalanan',
        'delivered'  => 'Terkirim',
    ];

    $statusPill = [
        'pending'    => 'sh-s-pending',
        'shipped'    => 'sh-s-shipped',
        'in_transit' => 'sh-s-transit',
        'delivered'  => 'sh-s-delivered',
    ];

    $ic = [
        'truck'   => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12',
        'clock'   => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
        'send'    => 'M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5',
        'map'     => 'M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z',
        'ok'      => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'cube'    => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        'search'  => 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z',
        'eye'     => 'M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z',
        'copy'    => 'M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184',
        'store'   => 'M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72',
    ];

    $currentStatus = request('status');

    $cards = [
        ['key' => '',           'label' => 'Total Pengiriman',  'value' => $statistics['total'],      'icon' => 'truck', 'c' => '#B84A62', 'b' => '#FBEFF2'],
        ['key' => 'pending',    'label' => 'Menunggu',          'value' => $statistics['pending'],    'icon' => 'clock', 'c' => '#B45309', 'b' => '#FEF3C7'],
        ['key' => 'shipped',    'label' => 'Dikirim',           'value' => $statistics['shipped'],    'icon' => 'send',  'c' => '#A03C53', 'b' => '#FBEFF2'],
        ['key' => 'in_transit', 'label' => 'Dalam Perjalanan',  'value' => $statistics['in_transit'], 'icon' => 'map',   'c' => '#6D4FD1', 'b' => '#F0ECFB'],
        ['key' => 'delivered',  'label' => 'Terkirim',          'value' => $statistics['delivered'],  'icon' => 'ok',    'c' => '#15803D', 'b' => '#E3F6EA'],
    ];

    $keep = array_filter([
        'q'    => request('q'),
        'from' => request('from'),
        'to'   => request('to'),
    ]);
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
.sh {
    --rw: #B84A62; --rw-d: #A03C53; --rw-soft: #FBEFF2; --rw-line: #F1D3DA;
    --ink: #1F2530; --mut: #6B7280; --line: #EDE6E8; --bg: #FAF7F8;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    color: var(--ink); -webkit-font-smoothing: antialiased;
}
.sh, .sh *, .sh *::before, .sh *::after { box-sizing: border-box; }
.sh a { text-decoration: none; color: inherit; }
.sh h1, .sh h2, .sh p { margin: 0; }
.sh svg { display: block; }

.sh-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 22px; border: 0; border-radius: 11px; cursor: pointer; font: inherit; font-size: .88rem; font-weight: 700; color: #fff !important; background: var(--rw); transition: background .15s, transform .15s, box-shadow .15s; }
.sh-btn:hover { background: var(--rw-d); transform: translateY(-1px); box-shadow: 0 12px 20px -14px rgba(184,74,98,.95); }
.sh-btn:focus-visible { outline: 3px solid var(--rw-line); outline-offset: 2px; }
.sh-btn svg { width: 18px; height: 18px; }
.sh-btn-line { color: var(--mut) !important; background: #fff; border: 1.5px solid var(--line); }
.sh-btn-line:hover { color: var(--rw-d) !important; background: var(--rw-soft); border-color: var(--rw-line); box-shadow: none; }

.sh-head { margin-bottom: 24px; }
.sh-head h1 { font-family: 'Lora', Georgia, serif; font-size: clamp(1.5rem, 3vw, 1.95rem); font-weight: 700; letter-spacing: -0.01em; }
.sh-head p { margin-top: 6px; font-size: .9rem; color: var(--mut); }

/* statistik */
.sh-stats { display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px; margin-bottom: 22px; }
.sh-stat { display: block; padding: 18px; border: 1.5px solid var(--line); border-radius: 16px; background: #fff; transition: transform .2s, box-shadow .2s, border-color .2s; }
.sh-stat:hover { transform: translateY(-3px); box-shadow: 0 18px 28px -22px rgba(80,40,60,.45); }
.sh-stat.on { border-color: var(--c); box-shadow: 0 0 0 3px var(--b); }
.sh-stat-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.sh-stat-top span { font-size: .8rem; font-weight: 600; color: var(--mut); }
.sh-stat-ico { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 12px; color: var(--c); background: var(--b); }
.sh-stat-ico svg { width: 20px; height: 20px; }
.sh-stat strong { display: block; margin-top: 12px; font-family: 'Lora', Georgia, serif; font-size: 1.8rem; font-weight: 700; line-height: 1; }

/* kartu + filter */
.sh-card { margin-bottom: 22px; border: 1px solid var(--line); border-radius: 18px; background: #fff; overflow: hidden; }
.sh-filter { padding: 22px 24px; }
.sh-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 16px; }
.sh-field label { display: block; margin-bottom: 8px; font-size: .78rem; font-weight: 700; color: #374151; }
.sh-input-wrap { position: relative; }
.sh-input-wrap svg { position: absolute; left: 14px; top: 50%; width: 18px; height: 18px; margin-top: -9px; color: #9CA3AF; pointer-events: none; }
.sh-input, .sh-select { width: 100%; height: 48px; padding: 0 16px; border: 1.5px solid var(--line); border-radius: 12px; outline: 0; font: inherit; font-size: .88rem; color: var(--ink); background: #FCFCFD; transition: border-color .15s, box-shadow .15s, background .15s; }
.sh-input-wrap .sh-input { padding-left: 42px; }
.sh-select { appearance: none; padding-right: 40px; cursor: pointer; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M19.5 8.25l-7.5 7.5-7.5-7.5'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; background-size: 18px; }
.sh-input::placeholder { color: #B0B4BD; }
.sh-input:focus, .sh-select:focus { border-color: var(--rw); background: #fff; box-shadow: 0 0 0 4px var(--rw-soft); }
.sh-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }

.sh-card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding: 20px 24px; border-bottom: 1px solid var(--line); }
.sh-card-head h2 { font-family: 'Lora', Georgia, serif; font-size: 1.15rem; font-weight: 700; }
.sh-card-head p { margin-top: 4px; font-size: .8rem; color: var(--mut); }
.sh-count { padding: 6px 14px; border-radius: 999px; font-size: .78rem; font-weight: 700; color: var(--rw-d); background: var(--rw-soft); border: 1px solid var(--rw-line); }

/* tabel */
.sh-scroll { overflow-x: auto; }
.sh-table { width: 100%; min-width: 1020px; border-collapse: collapse; text-align: left; font-size: .88rem; }
.sh-table thead th { padding: 14px 20px; font-size: .7rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; color: #8B8186; background: var(--bg); border-bottom: 1px solid var(--line); white-space: nowrap; }
.sh-table tbody td { padding: 16px 20px; vertical-align: middle; border-bottom: 1px solid #F3EEF0; }
.sh-table tbody tr { transition: background .15s; }
.sh-table tbody tr:hover { background: #FDF9FA; }
.sh-r { text-align: right; }

.sh-inv strong { display: block; font-size: .9rem; font-weight: 800; white-space: nowrap; }
.sh-id { display: inline-block; margin-top: 4px; padding: 2px 8px; border-radius: 6px; font-size: .7rem; font-weight: 600; color: var(--mut); background: #F4F0F2; white-space: nowrap; }
.sh-who strong { display: block; font-size: .86rem; font-weight: 700; }
.sh-who span { display: flex; align-items: center; gap: 6px; margin-top: 3px; max-width: 220px; font-size: .76rem; color: var(--mut); }
.sh-who span svg { width: 14px; height: 14px; flex-shrink: 0; color: var(--rw); }
.sh-who span em { font-style: normal; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.sh-courier strong { display: block; font-size: .86rem; font-weight: 700; white-space: nowrap; }
.sh-courier span { display: inline-block; margin-top: 4px; padding: 2px 9px; border-radius: 999px; font-size: .72rem; font-weight: 600; color: var(--rw-d); background: var(--rw-soft); border: 1px solid var(--rw-line); white-space: nowrap; }
.sh-courier span.none { color: var(--mut); background: #F4F0F2; border-color: transparent; }

.sh-resi { display: inline-flex; align-items: center; gap: 8px; }
.sh-resi code { padding: 4px 10px; border-radius: 8px; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .8rem; font-weight: 600; color: #374151; background: #F4F0F2; white-space: nowrap; }
.sh-copy { width: 30px; height: 30px; flex-shrink: 0; display: grid; place-items: center; border: 1.5px solid var(--line); border-radius: 8px; cursor: pointer; color: var(--mut); background: #fff; transition: all .15s; }
.sh-copy svg { width: 15px; height: 15px; }
.sh-copy:hover { color: var(--rw-d); border-color: var(--rw-line); background: var(--rw-soft); }
.sh-copy.done { color: #15703A; border-color: #CDEBD8; background: #EEF9F2; }
.sh-none { font-size: .8rem; color: #9CA3AF; }

.sh-pill { display: inline-flex; align-items: center; gap: 7px; padding: 6px 13px; border-radius: 999px; font-size: .76rem; font-weight: 700; white-space: nowrap; }
.sh-pill::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
.sh-s-pending { color: #92400E; background: #FEF3C7; } .sh-s-shipped { color: #A03C53; background: #FBEFF2; }
.sh-s-transit { color: #5B3FC0; background: #EFEAFB; } .sh-s-delivered { color: #15703A; background: #E3F6EA; }
.sh-s-other { color: #6B7280; background: #EEEBED; }

.sh-date strong { display: block; font-size: .86rem; font-weight: 600; white-space: nowrap; }
.sh-date span { display: block; margin-top: 3px; font-size: .76rem; color: var(--mut); }

.sh-op { display: inline-flex; align-items: center; gap: 7px; padding: 9px 15px; border-radius: 10px; font-size: .78rem; font-weight: 700; color: var(--rw-d); background: var(--rw-soft); white-space: nowrap; transition: all .15s; }
.sh-op svg { width: 16px; height: 16px; }
.sh-op:hover { color: #fff; background: var(--rw); }

.sh-empty { padding: 60px 24px !important; text-align: center; }
.sh-empty-ico { width: 64px; height: 64px; display: grid; place-items: center; margin: 0 auto; border-radius: 20px; color: var(--rw); background: var(--rw-soft); }
.sh-empty-ico svg { width: 30px; height: 30px; }
.sh-empty strong { display: block; margin-top: 16px; font-size: 1rem; }
.sh-empty p { max-width: 380px; margin: 6px auto 0; font-size: .86rem; line-height: 1.6; color: var(--mut); }

.sh-foot { padding: 16px 24px; border-top: 1px solid var(--line); }

@@media (max-width: 1180px) { .sh-stats { grid-template-columns: repeat(3, 1fr); } }
@@media (max-width: 900px) { .sh-grid { grid-template-columns: repeat(2, 1fr); } .sh-grid .sh-field:first-child { grid-column: span 2; } }
@@media (max-width: 640px) { .sh-stats { grid-template-columns: repeat(2, 1fr); } }
@@media (max-width: 520px) {
    .sh-stats { grid-template-columns: 1fr; gap: 12px; }
    .sh-grid { grid-template-columns: 1fr; } .sh-grid .sh-field:first-child { grid-column: auto; }
    .sh-filter { padding: 18px; } .sh-actions .sh-btn { flex: 1; }
}
@@media (prefers-reduced-motion: reduce) { .sh-stat, .sh-btn { transition: none; } }
</style>

<div class="sh">

    {{-- ================= HEADER ================= --}}
    <div class="sh-head">
        <h1>Pengiriman</h1>
        <p>Pantau status pengiriman dan informasi resi pesanan marketplace.</p>
    </div>

    {{-- ================= STATISTIK ================= --}}
    <div class="sh-stats">
        @foreach($cards as $card)
            @php
                $isOn = ($card['key'] === '' && !$currentStatus) || ($card['key'] !== '' && $currentStatus === $card['key']);
                $link = route('admin.shipments.index', $card['key'] === '' ? $keep : array_merge($keep, ['status' => $card['key']]));
            @endphp

            <a href="{{ $link }}" class="sh-stat {{ $isOn ? 'on' : '' }}" style="--c: {{ $card['c'] }}; --b: {{ $card['b'] }}">
                <div class="sh-stat-top">
                    <span>{{ $card['label'] }}</span>
                    <span class="sh-stat-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic[$card['icon']] }}"/></svg></span>
                </div>
                <strong>{{ number_format($card['value']) }}</strong>
            </a>
        @endforeach
    </div>

    {{-- ================= FILTER ================= --}}
    <div class="sh-card sh-filter">
        <form method="GET" action="{{ route('admin.shipments.index') }}">
            <div class="sh-grid">

                <div class="sh-field">
                    <label for="q">Cari Pengiriman</label>
                    <div class="sh-input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['search'] }}"/></svg>
                        <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Nomor invoice, resi, kurir, pembeli..." class="sh-input">
                    </div>
                </div>

                <div class="sh-field">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="sh-select">
                        <option value="">Semua Status</option>
                        @foreach($statusLabels as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sh-field">
                    <label for="from">Dari Tanggal</label>
                    <input type="date" id="from" name="from" value="{{ request('from') }}" class="sh-input">
                </div>

                <div class="sh-field">
                    <label for="to">Sampai Tanggal</label>
                    <input type="date" id="to" name="to" value="{{ request('to') }}" class="sh-input">
                </div>

            </div>

            <div class="sh-actions">
                <button type="submit" class="sh-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['search'] }}"/></svg>
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.shipments.index') }}" class="sh-btn sh-btn-line">Reset</a>
            </div>
        </form>
    </div>

    {{-- ================= TABEL ================= --}}
    <div class="sh-card">
        <div class="sh-card-head">
            <div>
                <h2>Daftar Pengiriman</h2>
                <p>Informasi pengiriman dari pesanan yang telah diproses penjual.</p>
            </div>
            <span class="sh-count">{{ number_format($shipments->total()) }} data</span>
        </div>

        <div class="sh-scroll">
            <table class="sh-table">
                <thead>
                    <tr>
                        <th>Transaksi</th>
                        <th>Pembeli</th>
                        <th>Kurir</th>
                        <th>Nomor Resi</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="sh-r">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($shipments as $shipment)
                        @php $transaction = $shipment->transaction; @endphp

                        <tr>
                            <td class="sh-inv">
                                <strong>{{ $transaction?->invoice_number ?? '-' }}</strong>
                                <span class="sh-id">ID Pengiriman #{{ $shipment->id }}</span>
                            </td>

                            <td class="sh-who">
                                <strong>{{ $transaction?->buyer?->name ?? '-' }}</strong>
                                <span>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['store'] }}"/></svg>
                                    <em>{{ $transaction?->sellerProfile?->store_name ?? 'Penjual tidak tersedia' }}</em>
                                </span>
                            </td>

                            <td class="sh-courier">
                                <strong>{{ $shipment->courier }}</strong>
                                @if($shipment->service)
                                    <span>{{ $shipment->service }}</span>
                                @else
                                    <span class="none">Layanan tidak dicantumkan</span>
                                @endif
                            </td>

                            <td>
                                @if($shipment->tracking_number)
                                    <span class="sh-resi">
                                        <code>{{ $shipment->tracking_number }}</code>
                                        <button type="button" class="sh-copy" data-copy="{{ $shipment->tracking_number }}" title="Salin nomor resi" aria-label="Salin nomor resi">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['copy'] }}"/></svg>
                                        </button>
                                    </span>
                                @else
                                    <span class="sh-none">-</span>
                                @endif
                            </td>

                            <td>
                                <span class="sh-pill {{ $statusPill[$shipment->status] ?? 'sh-s-other' }}">
                                    {{ $statusLabels[$shipment->status] ?? ucfirst($shipment->status) }}
                                </span>
                            </td>

                            <td class="sh-date">
                                <strong>{{ $shipment->created_at?->format('d M Y') ?? '-' }}</strong>
                                <span>{{ $shipment->created_at?->format('H:i') ?? '' }}</span>
                            </td>

                            <td class="sh-r">
                                @if ($transaction)
                                    <a href="{{ route('admin.transactions.show', $transaction->id) }}" class="sh-op">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['eye'] }}"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        Detail Transaksi
                                    </a>
                                @else
                                    <span class="sh-none">Tidak tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="sh-empty">
                                <div class="sh-empty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['cube'] }}"/></svg></div>
                                <strong>Belum ada data pengiriman</strong>
                                <p>Data pengiriman akan muncul setelah penjual memproses pengiriman pesanan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($shipments->hasPages())
            <div class="sh-foot">{{ $shipments->withQueryString()->links() }}</div>
        @endif
    </div>

</div>

<script>
(function () {
    document.querySelectorAll('.sh-copy').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var text = btn.getAttribute('data-copy');

            function ok() {
                btn.classList.add('done');
                setTimeout(function () { btn.classList.remove('done'); }, 1400);
            }

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(ok);
            } else {
                var t = document.createElement('textarea');
                t.value = text; document.body.appendChild(t); t.select();
                try { document.execCommand('copy'); ok(); } catch (e) {}
                document.body.removeChild(t);
            }
        });
    });
})();
</script>

@endsection