@extends('layouts.admin')

@section('title', 'Detail Transaksi')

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
        'pending_payment'  => 'td-s-pending',
        'paid'             => 'td-s-paid',
        'processing'       => 'td-s-processing',
        'shipped'          => 'td-s-shipped',
        'delivered'        => 'td-s-delivered',
        'completed'        => 'td-s-completed',
        'cancelled'        => 'td-s-cancelled',
        'refund_requested' => 'td-s-refreq',
        'refunded'         => 'td-s-refunded',
    ];

    $paymentLabels = ['pending' => 'Menunggu', 'paid' => 'Dibayar', 'expired' => 'Kedaluwarsa', 'failed' => 'Gagal'];
    $paymentPill   = ['pending' => 'td-s-pending', 'paid' => 'td-s-completed', 'expired' => 'td-s-cancelled', 'failed' => 'td-s-refunded'];

    $ic = [
        'back'   => 'M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18',
        'copy'   => 'M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184',
        'check'  => 'M4.5 12.75l6 6 9-13.5',
        'x'      => 'M6 18L18 6M6 6l12 12',
        'cube'   => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        'card'   => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z',
        'truck'  => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12',
        'image'  => 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.41a2.25 2.25 0 013.182 0l2.909 2.91m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z',
        'user'   => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z',
        'store'  => 'M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72',
        'clock'  => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
        'cash'   => 'M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    ];

    $orderedAt = $transaction->ordered_at ?? $transaction->created_at;
    $payment   = $transaction->latestPayment;
    $shipment  = $transaction->shipment;
    $fmt       = fn ($d) => $d?->format('d M Y, H:i');
    $rp        = fn ($v) => 'Rp' . number_format((float) $v, 0, ',', '.');

    $timeline = [
        ['Dipesan',  $orderedAt,                 false],
        ['Dibayar',  $transaction->paid_at,      false],
        ['Dikirim',  $shipment?->shipped_at,     false],
        ['Diterima', $shipment?->delivered_at,   false],
        ['Selesai',  $transaction->completed_at, false],
    ];

    if ($transaction->cancelled_at) {
        $timeline[] = ['Dibatalkan', $transaction->cancelled_at, true];
    }

    $buyerName = $transaction->buyer?->name ?? '-';
    $storeName = $transaction->sellerProfile?->store_name ?? '-';
    $totalQty  = (int) $transaction->details->sum('quantity');
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
.td {
    --rw: #B84A62; --rw-d: #A03C53; --rw-soft: #FBEFF2; --rw-line: #F1D3DA;
    --ink: #1F2530; --mut: #6B7280; --line: #EDE6E8; --bg: #FAF7F8;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    color: var(--ink); -webkit-font-smoothing: antialiased;
}
.td, .td *, .td *::before, .td *::after { box-sizing: border-box; }
.td a { text-decoration: none; color: inherit; }
.td h1, .td h2, .td p { margin: 0; }
.td svg { display: block; }

/* header */
.td-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 24px; }
.td-back { display: inline-flex; align-items: center; gap: 7px; font-size: .82rem; font-weight: 700; color: var(--rw); transition: color .15s; }
.td-back svg { width: 16px; height: 16px; transition: transform .15s; }
.td-back:hover { color: var(--rw-d); } .td-back:hover svg { transform: translateX(-3px); }
.td-head h1 { margin-top: 12px; font-family: 'Lora', Georgia, serif; font-size: clamp(1.5rem, 3vw, 1.95rem); font-weight: 700; letter-spacing: -0.01em; }
.td-head p { margin-top: 6px; font-size: .9rem; color: var(--mut); }

.td-pill { display: inline-flex; align-items: center; gap: 7px; padding: 6px 13px; border-radius: 999px; font-size: .76rem; font-weight: 700; white-space: nowrap; }
.td-pill::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
.td-pill-lg { padding: 9px 18px; font-size: .84rem; } .td-pill-lg::before { width: 8px; height: 8px; }
.td-s-pending { color: #92400E; background: #FEF3C7; } .td-s-paid { color: #0F766E; background: #DDF5F1; }
.td-s-processing { color: #A03C53; background: #FBEFF2; } .td-s-shipped { color: #5B3FC0; background: #EFEAFB; }
.td-s-delivered { color: #0E7490; background: #E0F4F8; } .td-s-completed { color: #15703A; background: #E3F6EA; }
.td-s-cancelled { color: #6B7280; background: #EEEBED; } .td-s-refreq { color: #C2410C; background: #FFEDD5; }
.td-s-refunded { color: #B3282E; background: #FDECEC; }

/* kartu */
.td-card { border: 1px solid var(--line); border-radius: 18px; background: #fff; overflow: hidden; box-shadow: 0 1px 2px rgba(31, 37, 48, .03); }
.td-card-head { display: flex; align-items: center; gap: 12px; padding: 16px 22px; border-bottom: 1px solid var(--line); background: linear-gradient(180deg, #FFFCFD, #fff); }
.td-hico { width: 34px; height: 34px; flex-shrink: 0; display: grid; place-items: center; border-radius: 10px; color: var(--rw); background: var(--rw-soft); border: 1px solid var(--rw-line); }
.td-hico svg { width: 18px; height: 18px; }
.td-card-head h2 { font-family: 'Lora', Georgia, serif; font-size: 1.05rem; font-weight: 700; }
.td-card-body { padding: 22px; }
.td-layout { display: grid; grid-template-columns: minmax(0, 1fr) 360px; gap: 22px; align-items: start; margin-top: 22px; }
.td-main, .td-side { display: grid; gap: 22px; }

/* invoice */
.td-inv { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; padding-bottom: 22px; border-bottom: 1px solid var(--line); }
.td-label { display: block; font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #9CA3AF; }
.td-inv-no { display: flex; align-items: center; gap: 10px; margin-top: 6px; }
.td-inv-no strong { font-family: 'Lora', Georgia, serif; font-size: 1.35rem; font-weight: 700; word-break: break-all; }
.td-copy { display: inline-flex; align-items: center; gap: 6px; padding: 6px 10px; border: 1.5px solid var(--line); border-radius: 9px; cursor: pointer; font: inherit; font-size: .72rem; font-weight: 700; color: var(--mut); background: #fff; transition: all .15s; flex-shrink: 0; }
.td-copy svg { width: 14px; height: 14px; }
.td-copy:hover { color: var(--rw-d); border-color: var(--rw-line); background: var(--rw-soft); }
.td-copy.done { color: #15703A; border-color: #CDEBD8; background: #EEF9F2; }
.td-inv-date { text-align: right; }
.td-inv-date p { margin-top: 6px; font-weight: 700; font-size: .92rem; }

/* timeline */
.td-tl { display: grid; grid-auto-flow: column; grid-auto-columns: 1fr; gap: 6px; margin-top: 26px; }
.td-step { position: relative; text-align: center; padding: 0 4px; }
.td-step::before { content: ""; position: absolute; top: 17px; left: -50%; width: 100%; height: 3px; background: #ECE6E9; z-index: 0; }
.td-step:first-child::before { display: none; }
.td-step.done::before { background: var(--rw); }
.td-dot { position: relative; z-index: 1; width: 36px; height: 36px; display: grid; place-items: center; margin: 0 auto; border-radius: 50%; color: #B7ADB2; background: #fff; border: 3px solid #ECE6E9; }
.td-dot svg { width: 16px; height: 16px; }
.td-step.done .td-dot { color: #fff; background: var(--rw); border-color: var(--rw); box-shadow: 0 0 0 4px var(--rw-soft); }
.td-step.cancel .td-dot { color: #fff; background: #D43F44; border-color: #D43F44; box-shadow: 0 0 0 4px #FDECEC; }
.td-step.cancel::before { background: #D43F44; }
.td-step strong { display: block; margin-top: 10px; font-size: .78rem; font-weight: 700; color: #9CA3AF; }
.td-step.done strong, .td-step.cancel strong { color: var(--ink); }
.td-step span { display: block; margin-top: 3px; font-size: .7rem; line-height: 1.4; color: var(--mut); }

/* ringkasan cepat */
.td-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-top: 22px; }
.td-stat { display: flex; align-items: center; gap: 14px; padding: 16px 18px; border: 1px solid var(--line); border-radius: 16px; background: #fff; box-shadow: 0 1px 2px rgba(31, 37, 48, .03); }
.td-stat-ico { width: 42px; height: 42px; flex-shrink: 0; display: grid; place-items: center; border-radius: 12px; color: var(--rw); background: var(--rw-soft); }
.td-stat-ico svg { width: 21px; height: 21px; }
.td-stat small { display: block; font-size: .68rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #9CA3AF; }
.td-stat strong { display: block; margin-top: 4px; font-size: .98rem; font-weight: 800; word-break: break-word; }
.td-stat-main { background: linear-gradient(135deg, #B84A62, #CF6B82); border-color: transparent; }
.td-stat-main .td-stat-ico { color: #fff; background: rgba(255, 255, 255, .18); }
.td-stat-main small { color: rgba(255, 255, 255, .78); }
.td-stat-main strong { color: #fff; font-family: 'Lora', Georgia, serif; font-size: 1.2rem; }

/* produk */
.td-items { display: grid; }
.td-item { display: flex; align-items: center; gap: 16px; padding: 16px 0; border-bottom: 1px solid var(--line); }
.td-item:first-child { padding-top: 0; } .td-item:last-child { padding-bottom: 0; border-bottom: 0; }
.td-thumb { width: 72px; height: 72px; flex-shrink: 0; display: grid; place-items: center; overflow: hidden; border-radius: 16px; color: #C3BAC0; background: #F4F0F2; border: 1px solid var(--line); }
.td-thumb img { width: 100%; height: 100%; object-fit: cover; }
.td-thumb svg { width: 28px; height: 28px; }
.td-item-info { min-width: 0; flex: 1; }
.td-item-info strong { display: block; font-size: .94rem; font-weight: 700; line-height: 1.4; }
.td-cat { display: inline-block; margin-top: 6px; padding: 3px 10px; border-radius: 999px; font-size: .72rem; font-weight: 600; color: var(--rw-d); background: var(--rw-soft); border: 1px solid var(--rw-line); }
.td-item-info p { margin-top: 6px; font-size: .84rem; color: var(--mut); }
.td-item-sub { text-align: right; flex-shrink: 0; }
.td-item-sub small { display: block; font-size: .72rem; color: #9CA3AF; }
.td-item-sub strong { display: block; margin-top: 4px; font-size: .96rem; font-weight: 800; }
.td-noitem { padding: 34px 0; text-align: center; font-size: .86rem; color: #9CA3AF; }

/* rincian */
.td-sum { display: grid; gap: 14px; font-size: .9rem; }
.td-sum-row { display: flex; justify-content: space-between; gap: 16px; }
.td-sum-row span { color: var(--mut); } .td-sum-row b { font-weight: 700; }
.td-sum-total { margin-top: 4px; padding: 16px 18px; border-radius: 14px; background: var(--rw-soft); border: 1px solid var(--rw-line); align-items: center; }
.td-sum-total span { font-weight: 800; color: var(--ink); font-size: .95rem; }
.td-sum-total b { font-family: 'Lora', Georgia, serif; font-size: 1.4rem; font-weight: 700; color: var(--rw); }

/* info 2 kolom (kolom utama) */
.td-kv { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 32px; }
.td-kv-item { padding: 14px 0; border-bottom: 1px solid var(--line); min-width: 0; }
.td-kv-item:nth-last-child(-n+2) { border-bottom: 0; }
.td-kv-item small { display: block; font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #9CA3AF; }
.td-kv-item p { margin-top: 5px; font-size: .9rem; font-weight: 600; word-break: break-word; }
.td-kv-pill { margin-top: 6px; }
.td-va { display: flex; align-items: center; gap: 8px; margin-top: 5px; flex-wrap: wrap; }
.td-va p { margin: 0; font-size: .9rem; font-weight: 600; word-break: break-all; }

/* daftar info (panel samping) */
.td-list { display: grid; }
.td-li { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; padding: 12px 0; border-bottom: 1px solid var(--line); font-size: .86rem; }
.td-li:first-child { padding-top: 0; } .td-li:last-child { padding-bottom: 0; border-bottom: 0; }
.td-li > span { flex-shrink: 0; color: var(--mut); }
.td-li > b { font-weight: 700; text-align: right; word-break: break-word; }
.td-li-copy { display: flex; align-items: center; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }
.td-li-copy b { font-weight: 700; word-break: break-all; }

.td-who { display: flex; align-items: center; gap: 14px; padding-bottom: 18px; margin-bottom: 18px; border-bottom: 1px solid var(--line); }
.td-avatar { width: 48px; height: 48px; flex-shrink: 0; display: grid; place-items: center; border-radius: 14px; font-family: 'Lora', Georgia, serif; font-size: 1.2rem; font-weight: 700; color: #fff; background: var(--rw); }
.td-avatar-alt { background: #6D4FD1; }
.td-who strong { display: block; font-size: .96rem; font-weight: 800; line-height: 1.3; }
.td-who span { display: block; margin-top: 3px; font-size: .76rem; color: var(--mut); }

.td-empty { display: grid; place-items: center; padding: 30px 16px; border-radius: 14px; text-align: center; background: var(--bg); }
.td-empty svg { width: 36px; height: 36px; margin: 0 auto; color: #C3BAC0; }
.td-empty p { margin-top: 10px; font-size: .86rem; color: var(--mut); }

@@media (max-width: 1100px) {
    .td-layout { grid-template-columns: 1fr; }
    .td-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@@media (max-width: 720px) {
    .td-card-body { padding: 20px 18px; }
    .td-stats { grid-template-columns: 1fr; }
    .td-kv { grid-template-columns: 1fr; }
    .td-kv-item:nth-last-child(2) { border-bottom: 1px solid var(--line); }
    .td-tl { grid-auto-flow: row; grid-template-columns: 1fr; gap: 18px; }
    .td-step { display: grid; grid-template-columns: 36px 1fr; column-gap: 14px; text-align: left; padding: 0; }
    .td-step::before { display: none; }
    .td-dot { grid-row: span 2; margin: 0; }
    .td-step strong { margin-top: 0; align-self: end; }
    .td-item { flex-wrap: wrap; } .td-item-sub { width: 100%; text-align: left; padding-left: 88px; }
    .td-inv-date { text-align: left; }
}
</style>

<div class="td">

    {{-- ================= HEADER ================= --}}
    <div class="td-head">
        <div>
            <a href="{{ route('admin.transactions.index') }}" class="td-back">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['back'] }}"/></svg>
                Kembali ke Daftar Transaksi
            </a>
            <h1>Detail Transaksi</h1>
            <p>Invoice {{ $transaction->invoice_number }}</p>
        </div>

                <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
            <span class="td-pill td-pill-lg {{ $statusPill[$transaction->status] ?? 'td-s-cancelled' }}">
                {{ $statusLabels[$transaction->status] ?? ucfirst($transaction->status) }}
            </span>

            @if($transaction->status === 'delivered')
                <form
                    action="{{ route('admin.transactions.complete', $transaction) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin menyelesaikan transaksi ini? Pendapatan penjual akan dicatat setelah transaksi selesai.')"
                >
                    @csrf
                    <button
                        type="submit"
                        style="border:0; border-radius:10px; padding:12px 18px; background:#be405b; color:#fff; font-weight:700; font-size:13px; cursor:pointer;"
                    >
                        Selesaikan Transaksi
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- ================= INVOICE + TIMELINE ================= --}}
    <div class="td-card">
        <div class="td-card-body">

            <div class="td-inv">
                <div>
                    <span class="td-label">Nomor Invoice</span>
                    <div class="td-inv-no">
                        <strong>{{ $transaction->invoice_number }}</strong>
                        <button type="button" class="td-copy" data-copy="{{ $transaction->invoice_number }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['copy'] }}"/></svg>
                            <span>Salin</span>
                        </button>
                    </div>
                </div>

                <div class="td-inv-date">
                    <span class="td-label">Tanggal Transaksi</span>
                    <p>{{ $fmt($orderedAt) ?? '-' }}</p>
                </div>
            </div>

            <div class="td-tl">
                @foreach($timeline as [$label, $time, $isCancel])
                    <div class="td-step {{ $isCancel ? 'cancel' : ($time ? 'done' : '') }}">
                        <div class="td-dot">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $isCancel ? $ic['x'] : $ic['check'] }}"/></svg>
                        </div>
                        <strong>{{ $label }}</strong>
                        <span>{{ $fmt($time) ?? 'Belum ada' }}</span>
                    </div>
                @endforeach
            </div>

        </div>
    </div>

    {{-- ================= RINGKASAN CEPAT ================= --}}
    <div class="td-stats">
        <div class="td-stat td-stat-main">
            <span class="td-stat-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['cash'] }}"/></svg></span>
            <div>
                <small>Total Pembayaran</small>
                <strong>{{ $rp($transaction->total_amount) }}</strong>
            </div>
        </div>

        <div class="td-stat">
            <span class="td-stat-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['cube'] }}"/></svg></span>
            <div>
                <small>Jumlah Barang</small>
                <strong>{{ $totalQty }} barang</strong>
            </div>
        </div>

        <div class="td-stat">
            <span class="td-stat-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['card'] }}"/></svg></span>
            <div>
                <small>Metode Pembayaran</small>
                <strong>{{ $payment?->payment_method ?? '-' }}</strong>
            </div>
        </div>

        <div class="td-stat">
            <span class="td-stat-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['truck'] }}"/></svg></span>
            <div>
                <small>Pengiriman</small>
                <strong>{{ $shipment ? ($shipment->courier ?: '-') : 'Belum dikirim' }}</strong>
            </div>
        </div>
    </div>

    <div class="td-layout">

        {{-- ================= KOLOM UTAMA ================= --}}
        <div class="td-main">

            {{-- Produk --}}
            <div class="td-card">
                <div class="td-card-head">
                    <span class="td-hico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['cube'] }}"/></svg></span>
                    <h2>Produk yang Dibeli</h2>
                </div>

                <div class="td-card-body">
                    <div class="td-items">
                        @forelse($transaction->details as $detail)
                            <div class="td-item">
                                <div class="td-thumb">
                                    @if($detail->product?->primaryImage)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($detail->product->primaryImage->image_path) }}"
                                             alt="{{ $detail->product_name }}" loading="lazy">
                                    @else
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['image'] }}"/></svg>
                                    @endif
                                </div>

                                <div class="td-item-info">
                                    <strong>{{ $detail->product_name }}</strong>
                                    <span class="td-cat">{{ $detail->product?->category?->name ?? 'Kategori tidak tersedia' }}</span>
                                    <p>{{ $detail->quantity }} &times; {{ $rp($detail->price) }}</p>
                                </div>

                                <div class="td-item-sub">
                                    <small>Subtotal</small>
                                    <strong>{{ $rp($detail->subtotal) }}</strong>
                                </div>
                            </div>
                        @empty
                            <p class="td-noitem">Tidak ada detail produk pada transaksi ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Rincian Pembayaran --}}
            <div class="td-card">
                <div class="td-card-head">
                    <span class="td-hico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['cash'] }}"/></svg></span>
                    <h2>Rincian Pembayaran</h2>
                </div>

                <div class="td-card-body">
                    <div class="td-sum">
                        <div class="td-sum-row"><span>Subtotal Produk</span><b>{{ $rp($transaction->subtotal) }}</b></div>
                        <div class="td-sum-row"><span>Biaya Pengiriman</span><b>{{ $rp($transaction->shipping_cost) }}</b></div>
                        <div class="td-sum-row"><span>Biaya Admin</span><b>{{ $rp($transaction->admin_fee) }}</b></div>

                        <div class="td-sum-row td-sum-total">
                            <span>Total Pembayaran</span>
                            <b>{{ $rp($transaction->total_amount) }}</b>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informasi Pembayaran --}}
            <div class="td-card">
                <div class="td-card-head">
                    <span class="td-hico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['card'] }}"/></svg></span>
                    <h2>Informasi Pembayaran</h2>
                </div>

                <div class="td-card-body">
                    @if($payment)
                        <div class="td-kv">
                            <div class="td-kv-item">
                                <small>Status Pembayaran</small>
                                <p class="td-kv-pill"><span class="td-pill {{ $paymentPill[$payment->status] ?? 'td-s-cancelled' }}">{{ $paymentLabels[$payment->status] ?? ucfirst($payment->status) }}</span></p>
                            </div>

                            <div class="td-kv-item">
                                <small>Nominal Pembayaran</small>
                                <p>{{ $rp($payment->amount) }}</p>
                            </div>

                            <div class="td-kv-item"><small>Metode Pembayaran</small><p>{{ $payment->payment_method }}</p></div>
                            <div class="td-kv-item"><small>Gateway</small><p>{{ $payment->gateway }}</p></div>

                            <div class="td-kv-item"><small>Kode Bank</small><p>{{ $payment->bank_code ?? '-' }}</p></div>

                            <div class="td-kv-item">
                                <small>Nomor Virtual Account</small>
                                <div class="td-va">
                                    <p>{{ $payment->va_number ?? '-' }}</p>
                                    @if($payment->va_number)
                                        <button type="button" class="td-copy" data-copy="{{ $payment->va_number }}">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['copy'] }}"/></svg>
                                            <span>Salin</span>
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <div class="td-kv-item"><small>Waktu Pembayaran</small><p>{{ $fmt($payment->paid_at) ?? '-' }}</p></div>
                            <div class="td-kv-item"><small>Batas Pembayaran</small><p>{{ $fmt($payment->expired_at) ?? '-' }}</p></div>
                        </div>
                    @else
                        <div class="td-empty">
                            <div>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['card'] }}"/></svg>
                                <p>Belum ada informasi pembayaran.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- ================= PANEL SAMPING ================= --}}
        <div class="td-side">

            {{-- Pembeli --}}
            <div class="td-card">
                <div class="td-card-head">
                    <span class="td-hico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['user'] }}"/></svg></span>
                    <h2>Informasi Pembeli</h2>
                </div>

                <div class="td-card-body">
                    <div class="td-who">
                        <span class="td-avatar">{{ strtoupper(mb_substr($buyerName, 0, 1)) }}</span>
                        <div><strong>{{ $buyerName }}</strong><span>Pembeli</span></div>
                    </div>

                    <div class="td-list">
                        <div class="td-li"><span>Email</span><b>{{ $transaction->buyer?->email ?? '-' }}</b></div>
                    </div>
                </div>
            </div>

            {{-- Penjual --}}
            <div class="td-card">
                <div class="td-card-head">
                    <span class="td-hico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['store'] }}"/></svg></span>
                    <h2>Informasi Penjual</h2>
                </div>

                <div class="td-card-body">
                    <div class="td-who">
                        <span class="td-avatar td-avatar-alt">{{ strtoupper(mb_substr($storeName, 0, 1)) }}</span>
                        <div><strong>{{ $storeName }}</strong><span>Toko penjual</span></div>
                    </div>

                    <div class="td-list">
                        <div class="td-li"><span>Pemilik Toko</span><b>{{ $transaction->sellerProfile?->user?->name ?? '-' }}</b></div>
                        <div class="td-li"><span>Kota</span><b>{{ $transaction->sellerProfile?->city ?? '-' }}</b></div>
                    </div>
                </div>
            </div>

            {{-- Pengiriman --}}
            <div class="td-card">
                <div class="td-card-head">
                    <span class="td-hico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['truck'] }}"/></svg></span>
                    <h2>Informasi Pengiriman</h2>
                </div>

                <div class="td-card-body">
                    @if($shipment)
                        <div class="td-list">
                            <div class="td-li"><span>Kurir</span><b>{{ $shipment->courier }}</b></div>
                            <div class="td-li"><span>Layanan</span><b>{{ $shipment->service }}</b></div>

                            <div class="td-li">
                                <span>Nomor Resi</span>
                                <div class="td-li-copy">
                                    <b>{{ $shipment->tracking_number ?? '-' }}</b>
                                    @if($shipment->tracking_number)
                                        <button type="button" class="td-copy" data-copy="{{ $shipment->tracking_number }}">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['copy'] }}"/></svg>
                                            <span>Salin</span>
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <div class="td-li"><span>Status</span><b>{{ ucfirst($shipment->status) }}</b></div>
                            <div class="td-li"><span>Tanggal Dikirim</span><b>{{ $fmt($shipment->shipped_at) ?? '-' }}</b></div>
                            <div class="td-li"><span>Tanggal Diterima</span><b>{{ $fmt($shipment->delivered_at) ?? '-' }}</b></div>
                        </div>
                    @else
                        <div class="td-empty">
                            <div>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['truck'] }}"/></svg>
                                <p>Belum ada informasi pengiriman.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

</div>

<script>
(function () {
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var text = btn.getAttribute('data-copy');
            var label = btn.querySelector('span');

            function ok() {
                btn.classList.add('done');
                label.textContent = 'Tersalin';
                setTimeout(function () { btn.classList.remove('done'); label.textContent = 'Salin'; }, 1600);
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