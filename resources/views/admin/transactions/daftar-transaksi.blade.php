@extends('layouts.admin')

@section('title', 'Manajemen Transaksi')

@section('content')

@php
    $statusLabels = [
        'pending_payment'  => 'Menunggu Pembayaran',
        'paid'             => 'Sudah Dibayar',
        'processing'       => 'Diproses',
        'shipped'          => 'Dikirim',
        'delivered'        => 'Diterima',
        'completed'        => 'Selesai',
        'cancelled'        => 'Dibatalkan',
        'refund_requested' => 'Pengajuan Refund',
        'refunded'         => 'Refund Selesai',
    ];

    $statusPill = [
        'pending_payment'  => 'tx-s-pending',
        'paid'             => 'tx-s-paid',
        'processing'       => 'tx-s-processing',
        'shipped'          => 'tx-s-shipped',
        'delivered'        => 'tx-s-delivered',
        'completed'        => 'tx-s-completed',
        'cancelled'        => 'tx-s-cancelled',
        'refund_requested' => 'tx-s-refreq',
        'refunded'         => 'tx-s-refunded',
    ];

    $paymentLabels = ['pending' => 'Menunggu', 'paid' => 'Dibayar', 'expired' => 'Kedaluwarsa', 'failed' => 'Gagal'];
    $paymentPill   = ['pending' => 'tx-s-pending', 'paid' => 'tx-s-completed', 'expired' => 'tx-s-cancelled', 'failed' => 'tx-s-refunded'];

    $ic = [
        'receipt' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z',
        'clock'   => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
        'cube'    => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        'truck'   => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12',
        'ok'      => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'refund'  => 'M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3',
        'search'  => 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z',
        'eye'     => 'M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z',
        'x'       => 'M6 18L18 6M6 6l12 12',
        'check'   => 'M4.5 12.75l6 6 9-13.5',
    ];

    $currentStatus = request('status');

    $cards = [
        ['key' => '',                 'label' => 'Total Transaksi',      'value' => $statistics['total'],            'hint' => 'Seluruh transaksi tercatat',     'icon' => 'receipt', 'c' => '#B84A62', 'b' => '#FBEFF2'],
        ['key' => 'pending_payment',  'label' => 'Menunggu Pembayaran',  'value' => $statistics['pending_payment'],  'hint' => 'Belum dibayar pembeli',          'icon' => 'clock',   'c' => '#B45309', 'b' => '#FEF3C7'],
        ['key' => 'processing',       'label' => 'Sedang Diproses',      'value' => $statistics['processing'],       'hint' => 'Diproses oleh penjual',          'icon' => 'cube',    'c' => '#A03C53', 'b' => '#FBEFF2'],
        ['key' => 'shipped',          'label' => 'Dalam Pengiriman',     'value' => $statistics['shipped'],          'hint' => 'Produk sudah dikirim',           'icon' => 'truck',   'c' => '#6D4FD1', 'b' => '#F0ECFB'],
        ['key' => 'completed',        'label' => 'Transaksi Selesai',    'value' => $statistics['completed'],        'hint' => 'Transaksi telah selesai',        'icon' => 'ok',      'c' => '#15803D', 'b' => '#E3F6EA'],
        ['key' => 'refund_requested', 'label' => 'Pengajuan Refund',     'value' => $statistics['refund_requested'], 'hint' => 'Menunggu penanganan refund',     'icon' => 'refund',  'c' => '#C2410C', 'b' => '#FFEDD5'],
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
.tx {
    --rw: #B84A62; --rw-d: #A03C53; --rw-soft: #FBEFF2; --rw-line: #F1D3DA;
    --ink: #1F2530; --mut: #6B7280; --line: #EDE6E8; --bg: #FAF7F8;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    color: var(--ink); -webkit-font-smoothing: antialiased;
}
.tx, .tx *, .tx *::before, .tx *::after { box-sizing: border-box; }
.tx a { text-decoration: none; color: inherit; }
.tx h1, .tx h2, .tx p { margin: 0; }
.tx svg { display: block; }

.tx-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 22px; border: 0; border-radius: 11px; cursor: pointer; font: inherit; font-size: .88rem; font-weight: 700; color: #fff !important; background: var(--rw); transition: background .15s, transform .15s, box-shadow .15s; }
.tx-btn:hover { background: var(--rw-d); transform: translateY(-1px); box-shadow: 0 12px 20px -14px rgba(184,74,98,.95); }
.tx-btn:focus-visible { outline: 3px solid var(--rw-line); outline-offset: 2px; }
.tx-btn svg { width: 18px; height: 18px; }
.tx-btn-line { color: var(--mut) !important; background: #fff; border: 1.5px solid var(--line); }
.tx-btn-line:hover { color: var(--rw-d) !important; background: var(--rw-soft); border-color: var(--rw-line); box-shadow: none; }

.tx-head { margin-bottom: 24px; }
.tx-head h1 { font-family: 'Lora', Georgia, serif; font-size: clamp(1.5rem, 3vw, 1.95rem); font-weight: 700; letter-spacing: -0.01em; }
.tx-head p { margin-top: 6px; font-size: .9rem; color: var(--mut); }

.tx-alert { position: relative; display: flex; gap: 12px; margin-bottom: 16px; padding: 14px 44px 14px 16px; border-radius: 13px; font-size: .86rem; line-height: 1.6; border: 1px solid; }
.tx-alert-ico { width: 22px; height: 22px; flex-shrink: 0; display: grid; place-items: center; border-radius: 50%; color: #fff; }
.tx-alert-ico svg { width: 12px; height: 12px; }
.tx-alert-ok { color: #15703A; background: #EEF9F2; border-color: #CDEBD8; } .tx-alert-ok .tx-alert-ico { background: #1F9D55; }
.tx-alert-err { color: #A32A30; background: #FEF1F1; border-color: #F6CFD1; } .tx-alert-err .tx-alert-ico { background: #D43F44; }
.tx-alert-x { position: absolute; top: 10px; right: 10px; width: 28px; height: 28px; display: grid; place-items: center; border: 0; border-radius: 8px; cursor: pointer; color: inherit; background: transparent; opacity: .6; transition: all .15s; }
.tx-alert-x:hover { opacity: 1; background: rgba(0,0,0,.05); }
.tx-alert-x svg { width: 16px; height: 16px; }

/* statistik */
.tx-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 22px; }
.tx-stat { display: block; padding: 18px; border: 1.5px solid var(--line); border-radius: 16px; background: #fff; transition: transform .2s, box-shadow .2s, border-color .2s; }
.tx-stat:hover { transform: translateY(-3px); box-shadow: 0 18px 28px -22px rgba(80,40,60,.45); }
.tx-stat.on { border-color: var(--c); box-shadow: 0 0 0 3px var(--b); }
.tx-stat-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.tx-stat-top span { font-size: .8rem; font-weight: 600; color: var(--mut); }
.tx-stat-ico { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 12px; color: var(--c); background: var(--b); }
.tx-stat-ico svg { width: 20px; height: 20px; }
.tx-stat strong { display: block; margin-top: 12px; font-family: 'Lora', Georgia, serif; font-size: 1.8rem; font-weight: 700; line-height: 1; }
.tx-stat small { display: block; margin-top: 8px; font-size: .72rem; color: #9CA3AF; }

/* kartu + filter */
.tx-card { margin-bottom: 22px; border: 1px solid var(--line); border-radius: 18px; background: #fff; overflow: hidden; }
.tx-filter { padding: 22px 24px; }
.tx-filter h2 { margin-bottom: 18px; font-family: 'Lora', Georgia, serif; font-size: 1.1rem; font-weight: 700; }
.tx-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
.tx-span2 { grid-column: span 2; }
.tx-field label { display: block; margin-bottom: 8px; font-size: .78rem; font-weight: 700; color: #374151; }
.tx-input-wrap { position: relative; }
.tx-input-wrap svg { position: absolute; left: 14px; top: 50%; width: 18px; height: 18px; margin-top: -9px; color: #9CA3AF; pointer-events: none; }
.tx-input, .tx-select { width: 100%; height: 48px; padding: 0 16px; border: 1.5px solid var(--line); border-radius: 12px; outline: 0; font: inherit; font-size: .88rem; color: var(--ink); background: #FCFCFD; transition: border-color .15s, box-shadow .15s, background .15s; }
.tx-input-wrap .tx-input { padding-left: 42px; }
.tx-select { appearance: none; padding-right: 40px; cursor: pointer; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M19.5 8.25l-7.5 7.5-7.5-7.5'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; background-size: 18px; }
.tx-input::placeholder { color: #B0B4BD; }
.tx-input:focus, .tx-select:focus { border-color: var(--rw); background: #fff; box-shadow: 0 0 0 4px var(--rw-soft); }
.tx-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }

.tx-card-head { padding: 20px 24px; border-bottom: 1px solid var(--line); }
.tx-card-head h2 { font-family: 'Lora', Georgia, serif; font-size: 1.15rem; font-weight: 700; }
.tx-card-head p { margin-top: 4px; font-size: .8rem; color: var(--mut); }

/* tabel */
.tx-scroll { overflow-x: auto; }
.tx-table { width: 100%; min-width: 1080px; border-collapse: collapse; text-align: left; font-size: .88rem; }
.tx-table thead th { padding: 14px 20px; font-size: .7rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; color: #8B8186; background: var(--bg); border-bottom: 1px solid var(--line); white-space: nowrap; }
.tx-table tbody td { padding: 16px 20px; vertical-align: middle; border-bottom: 1px solid #F3EEF0; }
.tx-table tbody tr { transition: background .15s; }
.tx-table tbody tr:hover { background: #FDF9FA; }
.tx-c { text-align: center; }

.tx-inv strong { display: block; font-size: .9rem; font-weight: 800; white-space: nowrap; }
.tx-id { display: inline-block; margin-top: 4px; padding: 2px 8px; border-radius: 6px; font-size: .7rem; font-weight: 600; color: var(--mut); background: #F4F0F2; }
.tx-who strong { display: block; font-size: .86rem; font-weight: 700; }
.tx-who span { display: block; margin-top: 3px; max-width: 200px; font-size: .76rem; color: var(--mut); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.tx-date strong { display: block; font-size: .86rem; font-weight: 600; white-space: nowrap; }
.tx-date span { display: block; margin-top: 3px; font-size: .76rem; color: var(--mut); }
.tx-total { font-weight: 800; white-space: nowrap; }
.tx-none { font-size: .78rem; color: #9CA3AF; }

.tx-pill { display: inline-flex; align-items: center; gap: 7px; padding: 6px 13px; border-radius: 999px; font-size: .76rem; font-weight: 700; white-space: nowrap; }
.tx-pill::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
.tx-s-pending { color: #92400E; background: #FEF3C7; } .tx-s-paid { color: #0F766E; background: #DDF5F1; }
.tx-s-processing { color: #A03C53; background: #FBEFF2; } .tx-s-shipped { color: #5B3FC0; background: #EFEAFB; }
.tx-s-delivered { color: #0E7490; background: #E0F4F8; } .tx-s-completed { color: #15703A; background: #E3F6EA; }
.tx-s-cancelled { color: #6B7280; background: #EEEBED; } .tx-s-refreq { color: #C2410C; background: #FFEDD5; }
.tx-s-refunded { color: #B3282E; background: #FDECEC; }

.tx-op { display: inline-flex; align-items: center; gap: 7px; padding: 9px 15px; border-radius: 10px; font-size: .78rem; font-weight: 700; color: var(--rw-d); background: var(--rw-soft); transition: all .15s; }
.tx-op svg { width: 16px; height: 16px; }
.tx-op:hover { color: #fff; background: var(--rw); }

.tx-empty { padding: 60px 24px !important; text-align: center; }
.tx-empty-ico { width: 64px; height: 64px; display: grid; place-items: center; margin: 0 auto; border-radius: 20px; color: var(--rw); background: var(--rw-soft); }
.tx-empty-ico svg { width: 30px; height: 30px; }
.tx-empty strong { display: block; margin-top: 16px; font-size: 1rem; }
.tx-empty p { margin-top: 6px; font-size: .86rem; color: var(--mut); }

.tx-foot { padding: 16px 24px; border-top: 1px solid var(--line); }
.tx-foot:empty { display: none; }

@@media (max-width: 1100px) { .tx-grid { grid-template-columns: repeat(2, 1fr); } .tx-span2 { grid-column: span 2; } }
@@media (max-width: 860px) { .tx-stats { grid-template-columns: repeat(2, 1fr); } }
@@media (max-width: 560px) {
    .tx-stats { grid-template-columns: 1fr; gap: 12px; }
    .tx-grid { grid-template-columns: 1fr; } .tx-span2 { grid-column: auto; }
    .tx-filter { padding: 18px; } .tx-actions .tx-btn { flex: 1; }
}
@@media (prefers-reduced-motion: reduce) { .tx-stat, .tx-btn { transition: none; } }
</style>

<div class="tx">

    {{-- ================= HEADER ================= --}}
    <div class="tx-head">
        <h1>Manajemen Transaksi</h1>
        <p>Pantau seluruh aktivitas transaksi antara pembeli dan penjual.</p>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    @if(session('success'))
        <div class="tx-alert tx-alert-ok" role="status">
            <span class="tx-alert-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['check'] }}"/></svg></span>
            <div>{{ session('success') }}</div>
            <button type="button" class="tx-alert-x" onclick="this.parentElement.remove()" aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['x'] }}"/></svg></button>
        </div>
    @endif

    @if($errors->any())
        <div class="tx-alert tx-alert-err" role="alert">
            <span class="tx-alert-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 7v6m0 4h.01"/></svg></span>
            <div>{{ $errors->first() }}</div>
            <button type="button" class="tx-alert-x" onclick="this.parentElement.remove()" aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['x'] }}"/></svg></button>
        </div>
    @endif

    {{-- ================= STATISTIK ================= --}}
    <div class="tx-stats">
        @foreach($cards as $card)
            @php
                $isOn = ($card['key'] === '' && !$currentStatus) || ($card['key'] !== '' && $currentStatus === $card['key']);
        $link = route(
            'admin.transactions.index',
            $card['key'] === '' ? [] : ['status' => $card['key']]
        );            @endphp

            <a href="{{ $link }}" class="tx-stat {{ $isOn ? 'on' : '' }}" style="--c: {{ $card['c'] }}; --b: {{ $card['b'] }}">
                <div class="tx-stat-top">
                    <span>{{ $card['label'] }}</span>
                    <span class="tx-stat-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic[$card['icon']] }}"/></svg></span>
                </div>
                <strong>{{ number_format($card['value']) }}</strong>
                <small>{{ $card['hint'] }}</small>
            </a>
        @endforeach
    </div>

    {{-- ================= FILTER ================= --}}
    <div class="tx-card tx-filter">
        <h2>Filter Transaksi</h2>

        <form action="{{ route('admin.transactions.index') }}" method="GET">
            <div class="tx-grid">

                <div class="tx-field tx-span2">
                    <label for="f_q">Cari Transaksi</label>
                    <div class="tx-input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['search'] }}"/></svg>
                        <input id="f_q" type="text" name="q" value="{{ request('q') }}" placeholder="Nomor invoice, nama pembeli, atau toko..." class="tx-input">
                    </div>
                </div>

                <div class="tx-field tx-span2">
                    <label for="f_status">Status Transaksi</label>
                    <select id="f_status" name="status" class="tx-select">
                        <option value="">Semua Status</option>
                        @foreach($statusLabels as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tx-field tx-span2">
                    <label for="f_from">Dari Tanggal</label>
                    <input id="f_from" type="date" name="from" value="{{ request('from') }}" class="tx-input">
                </div>

                <div class="tx-field tx-span2">
                    <label for="f_to">Sampai Tanggal</label>
                    <input id="f_to" type="date" name="to" value="{{ request('to') }}" class="tx-input">
                </div>

            </div>

            <div class="tx-actions">
                <button type="submit" class="tx-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['search'] }}"/></svg>
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.transactions.index') }}" class="tx-btn tx-btn-line">Reset Filter</a>
            </div>
        </form>
    </div>

    {{-- ================= TABEL ================= --}}
    <div class="tx-card">
        <div class="tx-card-head">
            <h2>Daftar Seluruh Transaksi</h2>
            <p>
                Menampilkan {{ $transactions->firstItem() ?? 0 }}–{{ $transactions->lastItem() ?? 0 }}
                dari {{ $transactions->total() }} transaksi
            </p>
        </div>

        <div class="tx-scroll">
            <table class="tx-table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Pembeli</th>
                        <th>Penjual</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th class="tx-c">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transactions as $transaction)
                        @php
                            $orderedAt = $transaction->ordered_at ?? $transaction->created_at;
                            $payment   = $transaction->latestPayment;
                        @endphp

                        <tr>
                            <td class="tx-inv">
                                <strong>{{ $transaction->invoice_number }}</strong>
                                <span class="tx-id">ID #{{ $transaction->id }}</span>
                            </td>

                            <td class="tx-who">
                                <strong>{{ $transaction->buyer?->name ?? '-' }}</strong>
                                <span>{{ $transaction->buyer?->email ?? '-' }}</span>
                            </td>

                            <td class="tx-who">
                                <strong>{{ $transaction->sellerProfile?->store_name ?? '-' }}</strong>
                                <span>{{ $transaction->sellerProfile?->user?->name ?? '-' }}</span>
                            </td>

                            <td class="tx-date">
                                <strong>{{ $orderedAt?->format('d M Y') ?? '-' }}</strong>
                                <span>{{ $transaction->ordered_at?->format('H:i') ?? '-' }}</span>
                            </td>

                            <td class="tx-total">Rp{{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</td>

                            <td>
                                @if($payment)
                                    <span class="tx-pill {{ $paymentPill[$payment->status] ?? 'tx-s-cancelled' }}">
                                        {{ $paymentLabels[$payment->status] ?? ucfirst($payment->status) }}
                                    </span>
                                @else
                                    <span class="tx-none">Belum tersedia</span>
                                @endif
                            </td>

                            <td>
                                <span class="tx-pill {{ $statusPill[$transaction->status] ?? 'tx-s-cancelled' }}">
                                    {{ $statusLabels[$transaction->status] ?? ucfirst($transaction->status) }}
                                </span>
                            </td>

                            <td class="tx-c">
                                <a href="{{ route('admin.transactions.show', $transaction) }}" class="tx-op">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['eye'] }}"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="tx-empty">
                                <div class="tx-empty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['receipt'] }}"/></svg></div>
                                <strong>Transaksi tidak ditemukan</strong>
                                <p>Belum ada transaksi atau tidak ada hasil yang sesuai filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="tx-foot">{{ $transactions->withQueryString()->links() }}</div>
    </div>

</div>

@endsection