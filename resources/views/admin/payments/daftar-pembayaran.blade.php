@extends('layouts.admin')

@section('title', 'Manajemen Pembayaran')

@section('content')

@php
    $statusLabels = [
        'pending'   => 'Menunggu',
        'paid'      => 'Berhasil',
        'expired'   => 'Kedaluwarsa',
        'failed'    => 'Gagal',
        'cancelled' => 'Dibatalkan',
    ];

    $statusPill = [
        'pending'   => 'py-s-pending',
        'paid'      => 'py-s-paid',
        'expired'   => 'py-s-expired',
        'failed'    => 'py-s-failed',
        'cancelled' => 'py-s-expired',
    ];

    $ic = [
        'card'    => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z',
        'clock'   => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
        'ok'      => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'calendar'=> 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
        'xcircle' => 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'money'   => 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z',
        'search'  => 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z',
        'eye'     => 'M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z',
        'copy'    => 'M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184',
        'bank'    => 'M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 12.75h.008v.008H12v-.008z',
    ];

    $currentStatus = request('status');

    $cards = [
        ['key' => '',        'label' => 'Total Pembayaran',      'value' => $statistics['total'],   'hint' => 'Seluruh catatan pembayaran',   'icon' => 'card',     'c' => '#B84A62', 'b' => '#FBEFF2'],
        ['key' => 'pending', 'label' => 'Menunggu Pembayaran',   'value' => $statistics['pending'], 'hint' => 'Menunggu konfirmasi',          'icon' => 'clock',    'c' => '#B45309', 'b' => '#FEF3C7'],
        ['key' => 'paid',    'label' => 'Pembayaran Berhasil',   'value' => $statistics['paid'],    'hint' => 'Pembayaran telah diterima',    'icon' => 'ok',       'c' => '#15803D', 'b' => '#E3F6EA'],
        ['key' => 'expired', 'label' => 'Kedaluwarsa',           'value' => $statistics['expired'], 'hint' => 'Melewati batas pembayaran',    'icon' => 'calendar', 'c' => '#6B7280', 'b' => '#EEEBED'],
        ['key' => 'failed',  'label' => 'Pembayaran Gagal',      'value' => $statistics['failed'],  'hint' => 'Pembayaran tidak berhasil',    'icon' => 'xcircle',  'c' => '#B3282E', 'b' => '#FDECEC'],
    ];

    $keep = array_filter([
        'q'    => request('q'),
        'bank' => request('bank'),
        'from' => request('from'),
        'to'   => request('to'),
    ]);
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
.py {
    --rw: #B84A62; --rw-d: #A03C53; --rw-soft: #FBEFF2; --rw-line: #F1D3DA;
    --ink: #1F2530; --mut: #6B7280; --line: #EDE6E8; --bg: #FAF7F8;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    color: var(--ink); -webkit-font-smoothing: antialiased;
}
.py, .py *, .py *::before, .py *::after { box-sizing: border-box; }
.py a { text-decoration: none; color: inherit; }
.py h1, .py h2, .py p { margin: 0; }
.py svg { display: block; }

.py-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 22px; border: 0; border-radius: 11px; cursor: pointer; font: inherit; font-size: .88rem; font-weight: 700; color: #fff !important; background: var(--rw); transition: background .15s, transform .15s, box-shadow .15s; }
.py-btn:hover { background: var(--rw-d); transform: translateY(-1px); box-shadow: 0 12px 20px -14px rgba(184,74,98,.95); }
.py-btn:focus-visible { outline: 3px solid var(--rw-line); outline-offset: 2px; }
.py-btn svg { width: 18px; height: 18px; }
.py-btn-line { color: var(--mut) !important; background: #fff; border: 1.5px solid var(--line); }
.py-btn-line:hover { color: var(--rw-d) !important; background: var(--rw-soft); border-color: var(--rw-line); box-shadow: none; }

.py-head { margin-bottom: 24px; }
.py-head h1 { font-family: 'Lora', Georgia, serif; font-size: clamp(1.5rem, 3vw, 1.95rem); font-weight: 700; letter-spacing: -0.01em; }
.py-head p { margin-top: 6px; font-size: .9rem; color: var(--mut); }

/* kartu dana */
.py-funds { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px; margin-bottom: 16px; padding: 26px 28px; border: 1px solid var(--rw-line); border-radius: 20px; background: var(--rw-soft); }
.py-funds-l { display: flex; align-items: center; gap: 18px; }
.py-funds-ico { width: 60px; height: 60px; flex-shrink: 0; display: grid; place-items: center; border-radius: 18px; color: #fff; background: var(--rw); }
.py-funds-ico svg { width: 30px; height: 30px; }
.py-funds small { display: block; font-size: .78rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--rw-d); }
.py-funds strong { display: block; margin-top: 6px; font-family: 'Lora', Georgia, serif; font-size: clamp(1.6rem, 3.4vw, 2.2rem); font-weight: 700; line-height: 1.1; letter-spacing: -0.01em; }
.py-funds p { margin-top: 6px; font-size: .82rem; color: #7A6269; }
.py-funds-r { padding: 12px 18px; border-radius: 14px; text-align: center; background: #fff; border: 1px solid var(--rw-line); }
.py-funds-r b { display: block; font-family: 'Lora', Georgia, serif; font-size: 1.4rem; font-weight: 700; color: var(--rw); }
.py-funds-r span { display: block; margin-top: 2px; font-size: .74rem; font-weight: 600; color: var(--mut); }

/* statistik */
.py-stats { display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px; margin-bottom: 22px; }
.py-stat { display: block; padding: 18px; border: 1.5px solid var(--line); border-radius: 16px; background: #fff; transition: transform .2s, box-shadow .2s, border-color .2s; }
.py-stat:hover { transform: translateY(-3px); box-shadow: 0 18px 28px -22px rgba(80,40,60,.45); }
.py-stat.on { border-color: var(--c); box-shadow: 0 0 0 3px var(--b); }
.py-stat-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.py-stat-top span { font-size: .8rem; font-weight: 600; color: var(--mut); }
.py-stat-ico { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 12px; color: var(--c); background: var(--b); }
.py-stat-ico svg { width: 20px; height: 20px; }
.py-stat strong { display: block; margin-top: 12px; font-family: 'Lora', Georgia, serif; font-size: 1.8rem; font-weight: 700; line-height: 1; }
.py-stat small { display: block; margin-top: 8px; font-size: .72rem; color: #9CA3AF; }

/* kartu + filter */
.py-card { margin-bottom: 22px; border: 1px solid var(--line); border-radius: 18px; background: #fff; overflow: hidden; }
.py-filter { padding: 22px 24px; }
.py-filter h2 { margin-bottom: 18px; font-family: 'Lora', Georgia, serif; font-size: 1.1rem; font-weight: 700; }
.py-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
.py-span2 { grid-column: span 2; }
.py-field label { display: block; margin-bottom: 8px; font-size: .78rem; font-weight: 700; color: #374151; }
.py-input-wrap { position: relative; }
.py-input-wrap svg { position: absolute; left: 14px; top: 50%; width: 18px; height: 18px; margin-top: -9px; color: #9CA3AF; pointer-events: none; }
.py-input, .py-select { width: 100%; height: 48px; padding: 0 16px; border: 1.5px solid var(--line); border-radius: 12px; outline: 0; font: inherit; font-size: .88rem; color: var(--ink); background: #FCFCFD; transition: border-color .15s, box-shadow .15s, background .15s; }
.py-input-wrap .py-input { padding-left: 42px; }
.py-select { appearance: none; padding-right: 40px; cursor: pointer; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M19.5 8.25l-7.5 7.5-7.5-7.5'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; background-size: 18px; }
.py-input::placeholder { color: #B0B4BD; }
.py-input:focus, .py-select:focus { border-color: var(--rw); background: #fff; box-shadow: 0 0 0 4px var(--rw-soft); }
.py-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }

.py-card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding: 20px 24px; border-bottom: 1px solid var(--line); }
.py-card-head h2 { font-family: 'Lora', Georgia, serif; font-size: 1.15rem; font-weight: 700; }
.py-card-head p { margin-top: 4px; font-size: .8rem; color: var(--mut); }

/* tabel */
.py-scroll { overflow-x: auto; }
.py-table { width: 100%; min-width: 1240px; border-collapse: collapse; text-align: left; font-size: .88rem; }
.py-table thead th { padding: 14px 20px; font-size: .7rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; color: #8B8186; background: var(--bg); border-bottom: 1px solid var(--line); white-space: nowrap; }
.py-table tbody td { padding: 16px 20px; vertical-align: middle; border-bottom: 1px solid #F3EEF0; }
.py-table tbody tr { transition: background .15s; }
.py-table tbody tr:hover { background: #FDF9FA; }
.py-r { text-align: right; }

.py-inv strong { display: block; font-size: .9rem; font-weight: 800; white-space: nowrap; }
.py-id { display: inline-block; margin-top: 4px; padding: 2px 8px; border-radius: 6px; font-size: .7rem; font-weight: 600; color: var(--mut); background: #F4F0F2; white-space: nowrap; }
.py-who strong { display: block; font-size: .86rem; font-weight: 700; }
.py-who span { display: block; margin-top: 3px; max-width: 200px; font-size: .76rem; color: var(--mut); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

.py-bank { display: inline-flex; align-items: center; gap: 7px; padding: 5px 12px; border-radius: 999px; font-size: .78rem; font-weight: 800; color: var(--rw-d); background: var(--rw-soft); border: 1px solid var(--rw-line); }
.py-bank svg { width: 14px; height: 14px; }
.py-method { display: block; margin-top: 5px; font-size: .72rem; font-weight: 600; letter-spacing: .02em; color: var(--mut); }

.py-va { display: inline-flex; align-items: center; gap: 8px; }
.py-va code { padding: 4px 10px; border-radius: 8px; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .8rem; font-weight: 600; color: #374151; background: #F4F0F2; white-space: nowrap; }
.py-copy { width: 30px; height: 30px; flex-shrink: 0; display: grid; place-items: center; border: 1.5px solid var(--line); border-radius: 8px; cursor: pointer; color: var(--mut); background: #fff; transition: all .15s; }
.py-copy svg { width: 15px; height: 15px; }
.py-copy:hover { color: var(--rw-d); border-color: var(--rw-line); background: var(--rw-soft); }
.py-copy.done { color: #15703A; border-color: #CDEBD8; background: #EEF9F2; }
.py-none { font-size: .8rem; color: #9CA3AF; }

.py-amount { font-weight: 800; white-space: nowrap; }
.py-date strong { display: block; font-size: .86rem; font-weight: 600; white-space: nowrap; }
.py-date span { display: block; margin-top: 3px; font-size: .76rem; color: var(--mut); }
.py-left { display: inline-block; margin-top: 5px; padding: 2px 9px; border-radius: 999px; font-size: .72rem; font-weight: 700; color: #92400E; background: #FEF3C7; white-space: nowrap; }
.py-left.over { color: #B3282E; background: #FDECEC; }

.py-pill { display: inline-flex; align-items: center; gap: 7px; padding: 6px 13px; border-radius: 999px; font-size: .76rem; font-weight: 700; white-space: nowrap; }
.py-pill::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
.py-s-pending { color: #92400E; background: #FEF3C7; } .py-s-paid { color: #15703A; background: #E3F6EA; }
.py-s-expired { color: #6B7280; background: #EEEBED; } .py-s-failed { color: #B3282E; background: #FDECEC; }
.py-s-other { color: #6B7280; background: #EEEBED; }

.py-op { display: inline-flex; align-items: center; gap: 7px; padding: 9px 15px; border-radius: 10px; font-size: .78rem; font-weight: 700; color: var(--rw-d); background: var(--rw-soft); white-space: nowrap; transition: all .15s; }
.py-op svg { width: 16px; height: 16px; }
.py-op:hover { color: #fff; background: var(--rw); }

.py-empty { padding: 60px 24px !important; text-align: center; }
.py-empty-ico { width: 64px; height: 64px; display: grid; place-items: center; margin: 0 auto; border-radius: 20px; color: var(--rw); background: var(--rw-soft); }
.py-empty-ico svg { width: 30px; height: 30px; }
.py-empty strong { display: block; margin-top: 16px; font-size: 1rem; }
.py-empty p { max-width: 380px; margin: 6px auto 0; font-size: .86rem; line-height: 1.6; color: var(--mut); }

.py-foot { padding: 16px 24px; border-top: 1px solid var(--line); }
.py-foot:empty { display: none; }

@@media (max-width: 1180px) { .py-stats { grid-template-columns: repeat(3, 1fr); } }
@@media (max-width: 1100px) { .py-grid { grid-template-columns: repeat(2, 1fr); } }
@@media (max-width: 640px) { .py-stats { grid-template-columns: repeat(2, 1fr); } }
@@media (max-width: 520px) {
    .py-stats { grid-template-columns: 1fr; gap: 12px; }
    .py-grid { grid-template-columns: 1fr; } .py-span2 { grid-column: auto; }
    .py-filter { padding: 18px; } .py-actions .py-btn { flex: 1; }
    .py-funds { padding: 20px 18px; } .py-funds-l { align-items: flex-start; } .py-funds-r { width: 100%; }
}
@@media (prefers-reduced-motion: reduce) { .py-stat, .py-btn { transition: none; } }
</style>

<div class="py">
    @if (session('success'))
        <div style="padding:13px 16px;margin-bottom:16px;border-radius:10px;background:#E3F6EA;color:#15703A;font-size:13px;font-weight:600">
            {{ session('success') }}
        </div>
    @endif


    {{-- ================= HEADER ================= --}}
    <div class="py-head">
        <h1>Manajemen Pembayaran</h1>
        <p>Pantau pembayaran QRIS dan transfer bank pembeli melalui sistem TRUSTMARKET.</p>
    </div>

    {{-- ================= DANA DITERIMA ================= --}}
    <div class="py-funds">
        <div class="py-funds-l">
            <span class="py-funds-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['money'] }}"/></svg></span>
            <div>
                <small>Total Dana Diterima</small>
                <strong>Rp{{ number_format((float) $statistics['total_paid'], 0, ',', '.') }}</strong>
                <p>Akumulasi pembayaran berstatus berhasil (paid)</p>
            </div>
        </div>

        <div class="py-funds-r">
            <b>{{ number_format($statistics['paid']) }}</b>
            <span>pembayaran berhasil</span>
        </div>
    </div>

    {{-- ================= STATISTIK ================= --}}
    <div class="py-stats">
        @foreach($cards as $card)
            @php
                $isOn = ($card['key'] === '' && !$currentStatus) || ($card['key'] !== '' && $currentStatus === $card['key']);
                $link = route('admin.payments.index', $card['key'] === '' ? $keep : array_merge($keep, ['status' => $card['key']]));
            @endphp

            <a href="{{ $link }}" class="py-stat {{ $isOn ? 'on' : '' }}" style="--c: {{ $card['c'] }}; --b: {{ $card['b'] }}">
                <div class="py-stat-top">
                    <span>{{ $card['label'] }}</span>
                    <span class="py-stat-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic[$card['icon']] }}"/></svg></span>
                </div>
                <strong>{{ number_format($card['value']) }}</strong>
                <small>{{ $card['hint'] }}</small>
            </a>
        @endforeach
    </div>

    {{-- ================= FILTER ================= --}}
    <div class="py-card py-filter">
        <h2>Filter Pembayaran</h2>

        <form action="{{ route('admin.payments.index') }}" method="GET">
            <div class="py-grid">

                <div class="py-field py-span2">
                    <label for="f_q">Cari Pembayaran</label>
                    <div class="py-input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['search'] }}"/></svg>
                        <input id="f_q" type="text" name="q" value="{{ request('q') }}" placeholder="Invoice, nama pembeli, atau referensi pembayaran..." class="py-input">
                    </div>
                </div>

                <div class="py-field">
                    <label for="f_status">Status Pembayaran</label>
                    <select id="f_status" name="status" class="py-select">
                        <option value="">Semua Status</option>
                        @foreach($statusLabels as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="py-field">
                    <label for="f_bank">Bank</label>
                    <select id="f_bank" name="bank" class="py-select">
                        <option value="">Semua Bank</option>
                        @foreach($banks as $bank)
                            <option value="{{ $bank }}" @selected(request('bank') === $bank)>{{ strtoupper($bank) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="py-field">
                    <label for="f_from">Dari Tanggal</label>
                    <input id="f_from" type="date" name="from" value="{{ request('from') }}" class="py-input">
                </div>

                <div class="py-field">
                    <label for="f_to">Sampai Tanggal</label>
                    <input id="f_to" type="date" name="to" value="{{ request('to') }}" class="py-input">
                </div>

            </div>

            <div class="py-actions">
                <button type="submit" class="py-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['search'] }}"/></svg>
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.payments.index') }}" class="py-btn py-btn-line">Reset Filter</a>
            </div>
        </form>
    </div>

    {{-- ================= TABEL ================= --}}
    <div class="py-card">
        <div class="py-card-head">
            <div>
                <h2>Daftar Pembayaran</h2>
                <p>
                    Menampilkan {{ $payments->firstItem() ?? 0 }}–{{ $payments->lastItem() ?? 0 }}
                    dari {{ $payments->total() }} pembayaran
                </p>
            </div>
        </div>

        <div class="py-scroll">
            <table class="py-table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Pembeli</th>
                        <th>Metode</th>
                        <th>Referensi / Bukti</th>
                        <th>Nominal</th>
                        <th>Tanggal</th>
                        <th>Kedaluwarsa</th>
                        <th>Status</th>
                        <th class="py-r">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payments as $payment)
                        @php
                            $transaction = $payment->transaction;
                            $isPending   = $payment->status === 'pending' && $payment->expired_at;
                        @endphp

                        <tr>
                            <td class="py-inv">
                                <strong>{{ $transaction?->invoice_number ?? '-' }}</strong>
                                <span class="py-id">Pembayaran #{{ $payment->id }}</span>
                            </td>

                            <td class="py-who">
                                <strong>{{ $transaction?->buyer?->name ?? '-' }}</strong>
                                <span>{{ $transaction?->buyer?->email ?? '-' }}</span>
                            </td>

                                                        <td>
                                <span class="py-bank">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['bank'] }}"/></svg>
                                    @if($payment->payment_method === 'qris_simulation')
                                        QRIS
                                    @elseif($payment->payment_method === 'bank_transfer')
                                        {{ $payment->destination_bank_name ?? 'Transfer Bank' }}
                                    @else
                                        {{ strtoupper($payment->bank_code ?? '-') }}
                                    @endif
                                </span>
                                <span class="py-method">
                                    {{ strtoupper(str_replace('_', ' ', $payment->payment_method ?? '-')) }}
                                </span>
                            </td>

                                                        <td>
                                <span class="py-va">
                                    <code>{{ $payment->external_id }}</code>
                                    <button type="button" class="py-copy" data-copy="{{ $payment->external_id }}" title="Salin referensi pembayaran" aria-label="Salin referensi pembayaran">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['copy'] }}"/></svg>
                                    </button>
                                </span>

                                @if($payment->payment_method === 'bank_transfer')
                                    <span class="py-method">
                                        Pengirim: {{ $payment->sender_name ?? '-' }}
                                    </span>
                                    <span class="py-method">
                                        Ref: {{ $payment->transfer_reference ?? '-' }}
                                    </span>
                                    @if($payment->proof_path)
                                        <a href="{{ asset('storage/' . $payment->proof_path) }}" target="_blank" rel="noopener" class="py-op" style="margin-top:7px">
                                            Lihat Bukti Transfer
                                        </a>
                                    @endif
                                @elseif($payment->payment_method === 'qris_simulation')
                                    <span class="py-method">Pembayaran QRIS</span>
                                @endif
                            </td>

                            <td class="py-amount">Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}</td>

                            <td class="py-date">
                                <strong>{{ $payment->created_at?->format('d M Y') ?? '-' }}</strong>
                                <span>{{ $payment->created_at?->format('H:i') ?? '-' }}</span>
                            </td>

                            <td class="py-date">
                                <strong>{{ $payment->expired_at?->format('d M Y') ?? '-' }}</strong>
                                <span>{{ $payment->expired_at?->format('H:i') ?? '' }}</span>
                                @if($isPending)
                                    <em class="py-left" data-expire="{{ $payment->expired_at->toIso8601String() }}" style="font-style: normal">Menghitung...</em>
                                @endif
                            </td>

                            <td>
                                <span class="py-pill {{ $statusPill[$payment->status] ?? 'py-s-other' }}">
                                    {{ $statusLabels[$payment->status] ?? ucfirst($payment->status) }}
                                </span>
                            </td>

                                                        <td class="py-r">
                                @if($payment->payment_method === 'bank_transfer' && $payment->status === 'pending' && $payment->proof_path)
                                    <form action="{{ route('admin.payments.verify', $payment->id) }}" method="POST" style="margin-bottom:8px">
                                        @csrf
                                        <button type="submit" class="py-op" onclick="return confirm('Apakah bukti transfer ini sudah diperiksa dan sesuai?')">
                                            Verifikasi Pembayaran
                                        </button>
                                    </form>
                                @endif

                                @if($transaction)
                                    <a href="{{ route('admin.transactions.show', $transaction->id) }}" class="py-op">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['eye'] }}"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        Detail
                                    </a>
                                @else
                                    <span class="py-none">Tidak tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-empty">
                                <div class="py-empty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['card'] }}"/></svg></div>
                                <strong>Belum ada pembayaran</strong>
                                <p>Data pembayaran akan muncul setelah pembeli memilih metode pembayaran.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="py-foot">{{ $payments->withQueryString()->links() }}</div>
    </div>

</div>

<script>
(function () {
    /* Salin nomor VA */
    document.querySelectorAll('.py-copy').forEach(function (btn) {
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

    /* Hitung mundur batas pembayaran */
    var badges = document.querySelectorAll('[data-expire]');
    function tick() {
        var now = Date.now();
        badges.forEach(function (el) {
            var diff = new Date(el.getAttribute('data-expire')).getTime() - now;

            if (isNaN(diff)) { el.style.display = 'none'; return; }

            if (diff <= 0) {
                el.textContent = 'Melewati batas';
                el.classList.add('over');
                return;
            }

            var mins  = Math.floor(diff / 60000);
            var days  = Math.floor(mins / 1440);
            var hours = Math.floor((mins % 1440) / 60);
            var m     = mins % 60;
            var text  = days > 0 ? days + ' hari ' + hours + ' jam'
                      : hours > 0 ? hours + ' jam ' + m + ' menit'
                      : Math.max(m, 1) + ' menit';

            el.textContent = 'Sisa ' + text;
        });
    }
    if (badges.length) { tick(); setInterval(tick, 30000); }
})();
</script>

@endsection