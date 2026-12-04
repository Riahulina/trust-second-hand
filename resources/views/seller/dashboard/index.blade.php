@extends('layouts.seller')

@section('title', 'Dashboard')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

<style>
/* ==========================================================================
   DASHBOARD PENJUAL - tema CORAL (kerabat dekat rose milik admin & pembeli)
   Nama class sengaja tidak memakai kata "card", "stat", atau "box" supaya
   tidak kena aturan global layout (penyebab border bertumpuk).
   ========================================================================== */
.sd {
    --sd: #d92638;          /* coral: saudara dari rose #d92638 */
    --sd-d: #be123c;
    --sd-soft: #fff2ee;
    --sd-hover: #fff7f4;
    --sd-line: #f4e4df;
    --ink: #1f2937;
    --mut: #6b7280;
    --faint: #9ca3af;

    display: grid; gap: 20px;
    font-family: 'Manrope', system-ui, sans-serif; color: var(--ink);
    -webkit-font-smoothing: antialiased;
}
.sd, .sd *, .sd *::before, .sd *::after { box-sizing: border-box; }
.sd svg { display: block; flex-shrink: 0; }
.sd a { text-decoration: none; }
.sd h1, .sd h2, .sd h3, .sd p { margin: 0; }

@keyframes sd-rise { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
@keyframes sd-grow { from { width: 0; } }
.sd > * { animation: sd-rise .4s ease both; }
.sd > *:nth-child(2) { animation-delay: .05s; }
.sd > *:nth-child(3) { animation-delay: .1s; }
.sd > *:nth-child(4) { animation-delay: .15s; }
@@media (prefers-reduced-motion: reduce) { .sd > *, .sd-bar-fill { animation: none !important; } }

/* ---------- PILL ---------- */
.sd-pill { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 999px; font-size: .76rem; font-weight: 700; line-height: 1; white-space: nowrap; }
.sd-pill svg { width: 14px; height: 14px; }
.sd-pill i { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
.p-grey { background: #f2f4f7; color: #475467; }
.p-wait { background: #fffaeb; color: #b54708; }
.p-ok   { background: #ecfdf3; color: #067647; }
.p-no   { background: #fef3f2; color: #b42318; }
.p-rev  { background: #eff8ff; color: #175cd3; }

/* ---------- TOMBOL (melawan aturan global di layout) ---------- */
.sd .sd-btn.sd-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    height: 42px; padding: 0 18px; margin: 0;
    font: inherit; font-size: .85rem; font-weight: 700; line-height: 1; white-space: nowrap; cursor: pointer;
    background: #fff !important; color: #4b5563 !important;
    border: 1px solid #ecdfda !important; border-radius: 10px !important;
    box-shadow: none !important; transform: none !important;
    transition: background-color .15s ease, color .15s ease, border-color .15s ease;
}
.sd .sd-btn.sd-btn svg { width: 17px; height: 17px; }
.sd .sd-btn.sd-btn:hover { background: var(--sd-hover) !important; color: var(--sd-d) !important; }
.sd .sd-btn.sd-btn:focus-visible { outline: 2px solid var(--sd); outline-offset: 2px; }
.sd .sd-btn.sd-btn.is-primary { background: var(--sd) !important; color: #fff !important; border-color: var(--sd) !important; }
.sd .sd-btn.sd-btn.is-primary:hover { background: var(--sd-d) !important; color: #fff !important; border-color: var(--sd-d) !important; }

.sd .sd-link.sd-link { display: inline-flex; align-items: center; gap: 6px; font-size: .82rem; font-weight: 700; color: var(--sd-d) !important; white-space: nowrap; }
.sd .sd-link.sd-link svg { width: 15px; height: 15px; transition: transform .15s ease; }
.sd .sd-link.sd-link:hover svg { transform: translateX(3px); }

/* ---------- PANEL ---------- */
.sd-panel { background: #fff; border: 1px solid var(--sd-line); border-radius: 16px; overflow: hidden; }
.sd-panel-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 18px 20px; }
.sd-panel-head h2 { font-family: 'Sora', sans-serif; font-size: 1rem; font-weight: 700; letter-spacing: -0.01em; }
.sd-panel-head p { margin-top: 3px; font-size: .8rem; font-weight: 500; color: var(--mut); }
.sd-panel-body { padding: 0 20px 22px; }

/* ---------- HERO TOKO ---------- */
.sd-hero-band { height: 88px; background: linear-gradient(120deg, #ffe3da 0%, #fff2ee 55%, #fffaf7 100%); }
.sd-hero-body { display: flex; align-items: flex-start; gap: 20px; padding: 0 24px 22px; }
.sd-ava { width: 76px; height: 76px; flex-shrink: 0; margin-top: -38px; display: grid; place-items: center; border-radius: 18px; background: var(--sd); color: #fff; font-family: 'Sora', sans-serif; font-size: 1.8rem; font-weight: 700; box-shadow: 0 0 0 4px #fff; }
.sd-hero-info { flex: 1; min-width: 0; padding-top: 14px; }
.sd-hello { font-size: .82rem; font-weight: 600; color: var(--mut); }
.sd-hero-info h1 { margin-top: 3px; font-family: 'Sora', sans-serif; font-size: 1.45rem; font-weight: 700; line-height: 1.25; letter-spacing: -0.02em; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.sd-hero-meta { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
.sd-hero-actions { display: flex; flex-wrap: wrap; gap: 10px; padding-top: 14px; }

.sd-notice { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 14px 24px; font-size: .85rem; font-weight: 600; line-height: 1.55; }
.sd-notice-txt { display: flex; align-items: flex-start; gap: 10px; }
.sd-notice-txt svg { width: 20px; height: 20px; margin-top: 1px; }
.sd-notice.info { background: #eff8ff; color: #175cd3; }
.sd-notice.warn { background: #fffaeb; color: #b54708; }
.sd-notice a { font-weight: 800; text-decoration: underline; text-underline-offset: 3px; color: inherit; white-space: nowrap; }

/* ---------- KPI ---------- */
.sd-kpis { display: grid; gap: 16px; grid-template-columns: repeat(4, minmax(0, 1fr)); }
.sd-kpi { padding: 18px; background: #fff; border: 1px solid var(--sd-line); border-radius: 16px; }
.sd-kpi-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.sd-kpi-top span.l { font-size: .8rem; font-weight: 700; color: var(--mut); }
.sd-kpi-ico { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 11px; }
.sd-kpi-ico svg { width: 21px; height: 21px; }
.sd-kpi strong { display: block; margin-top: 16px; font-family: 'Sora', sans-serif; font-size: 1.85rem; font-weight: 700; line-height: 1.1; letter-spacing: -0.03em; }
.sd-kpi strong.sm { font-size: 1.5rem; margin-top: 18px; }
.sd-kpi p { margin-top: 6px; font-size: .76rem; font-weight: 500; color: var(--faint); }
.t-coral  { background: #fff2ee; color: #e8553a; }
.t-green  { background: #ecfdf3; color: #067647; }
.t-amber  { background: #fffaeb; color: #b54708; }
.t-violet { background: #f4f3ff; color: #5925dc; }

/* ---------- 2 KOLOM ---------- */
.sd-cols { display: grid; gap: 20px; grid-template-columns: repeat(2, minmax(0, 1fr)); }

.sd-bars { display: grid; gap: 18px; }
.sd-bar-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; font-size: .84rem; }
.sd-bar-row span { font-weight: 600; color: #4b5563; }
.sd-bar-row b { font-weight: 800; }
.sd-bar-track { height: 8px; overflow: hidden; border-radius: 99px; background: #f6efed; }
.sd-bar-fill { height: 100%; border-radius: 99px; animation: sd-grow .8s ease .2s both; }
.b-active   { background: #12b76a; }
.b-draft    { background: #98a2b3; }
.b-inactive { background: #f79009; }
.b-banned   { background: #f04438; }

.sd-list { display: grid; }
.sd-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 0; border-top: 1px solid #f8efec; }
.sd-row:first-child { border-top: 0; padding-top: 0; }
.sd-row-l { display: flex; align-items: center; gap: 10px; font-size: .86rem; font-weight: 600; color: #4b5563; }
.sd-row-l i { width: 8px; height: 8px; border-radius: 50%; }
.sd-count { min-width: 34px; padding: 4px 11px; border-radius: 999px; background: var(--sd-soft); color: var(--sd-d); font-size: .8rem; font-weight: 800; text-align: center; }

.sd-empty { display: grid; justify-items: center; padding: 28px 16px 8px; text-align: center; }
.sd-empty-ico { width: 52px; height: 52px; display: grid; place-items: center; border-radius: 14px; background: var(--sd-soft); color: var(--sd); }
.sd-empty-ico svg { width: 26px; height: 26px; }
.sd-empty strong { margin-top: 12px; font-size: .92rem; font-weight: 700; }
.sd-empty p { margin-top: 4px; font-size: .82rem; font-weight: 500; color: var(--mut); }

/* ---------- TABEL ---------- */
.sd-tablewrap { overflow-x: auto; border-top: 1px solid var(--sd-line); }
.sd-table { width: 100%; min-width: 700px; border-collapse: collapse; text-align: left; font-size: .875rem; }
.sd-table th { padding: 12px 20px; background: #fdf9f7; font-size: .68rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #8b8186; white-space: nowrap; }
.sd-table td { padding: 14px 20px; vertical-align: middle; border-top: 1px solid #f8efec; }
.sd-table tbody tr:first-child td { border-top: 0; }
.sd-table tbody tr { transition: background-color .15s ease; }
.sd-table tbody tr:hover { background: #fffaf8; }
.sd-prod { display: flex; align-items: center; gap: 12px; min-width: 0; }
.sd-thumb { width: 46px; height: 46px; flex-shrink: 0; object-fit: cover; border-radius: 10px; background: #f6efed; }
.sd-thumb-ph { width: 46px; height: 46px; flex-shrink: 0; display: grid; place-items: center; border-radius: 10px; background: #f6efed; color: #b7aaa5; }
.sd-thumb-ph svg { width: 22px; height: 22px; }
.sd-pname { font-weight: 700; line-height: 1.35; }
.sd-muted { color: var(--mut); }
.sd-price { font-weight: 700; white-space: nowrap; }
.sd-low { color: #b54708; font-weight: 700; }
.sd-zero { color: #b42318; font-weight: 700; }

.sd-table-empty { padding: 56px 20px; text-align: center; }

/* ---------- RESPONSIF ---------- */
@@media (max-width: 1180px) { .sd-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@@media (max-width: 900px) { .sd-cols { grid-template-columns: minmax(0, 1fr); } }
@@media (max-width: 720px) {
    .sd-hero-body { flex-direction: column; gap: 4px; padding: 0 18px 20px; }
    .sd-hero-info { padding-top: 6px; width: 100%; }
    .sd-hero-actions { padding-top: 6px; }
    .sd-notice { flex-direction: column; align-items: flex-start; gap: 8px; padding: 14px 18px; }
}
@@media (max-width: 520px) {
    .sd-kpis { grid-template-columns: minmax(0, 1fr); }
    .sd-panel-head { padding-left: 16px; padding-right: 16px; }
    .sd-panel-body { padding: 0 16px 20px; }
}
</style>

@php
    $verificationLabels = [
        'not_submitted' => 'Belum Mengajukan',
        'pending'       => 'Sedang Diperiksa',
        'approved'      => 'Terverifikasi',
        'rejected'      => 'Ditolak',
        'revision'      => 'Perlu Revisi',
    ];

    $verificationColors = [
        'not_submitted' => 'p-grey',
        'pending'       => 'p-wait',
        'approved'      => 'p-ok',
        'rejected'      => 'p-no',
        'revision'      => 'p-rev',
    ];

    $productStatusLabels = [
        'draft'    => 'Draft',
        'active'   => 'Aktif',
        'inactive' => 'Nonaktif',
        'banned'   => 'Diblokir',
    ];

    $productStatusColors = [
        'draft'    => 'p-grey',
        'active'   => 'p-ok',
        'inactive' => 'p-wait',
        'banned'   => 'p-no',
    ];

    $productBarColors = [
        'active'   => 'b-active',
        'draft'    => 'b-draft',
        'inactive' => 'b-inactive',
        'banned'   => 'b-banned',
    ];

    // Label & warna titik untuk status pesanan (status yang tidak dikenal tetap tampil apa adanya)
    $orderLabels = [
        'pending'          => 'Menunggu',
        'awaiting_payment' => 'Menunggu Pembayaran',
        'paid'             => 'Dibayar',
        'processing'       => 'Diproses',
        'shipped'          => 'Dikirim',
        'delivered'        => 'Diterima',
        'completed'        => 'Selesai',
        'cancelled'        => 'Dibatalkan',
        'refunded'         => 'Dikembalikan',
    ];
    $orderDots = [
        'pending' => '#f79009', 'awaiting_payment' => '#f79009', 'paid' => '#2e90fa', 'processing' => '#e8553a',
        'shipped' => '#7a5af8', 'delivered' => '#12b76a', 'completed' => '#12b76a', 'cancelled' => '#f04438', 'refunded' => '#98a2b3',
    ];

    $productTotal = max(1, (int) $productStatistics['total']);

    $bagIcon = 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z';
    $cubeIcon = 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9';
    $shieldIcon = 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z';
@endphp

<div class="sd">

    {{-- ================= HERO TOKO ================= --}}
    <section class="sd-panel">
        <div class="sd-hero-band"></div>

        <div class="sd-hero-body">
            <div class="sd-ava">{{ mb_strtoupper(mb_substr($profile->store_name, 0, 1)) }}</div>

            <div class="sd-hero-info">
                <p class="sd-hello">Selamat datang, {{ auth()->user()->name }}</p>
                <h1>{{ $profile->store_name }}</h1>

                <div class="sd-hero-meta">
                    <span class="sd-pill {{ $verificationColors[$verificationStatus] ?? 'p-grey' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $shieldIcon }}"/></svg>
                        {{ $verificationLabels[$verificationStatus] ?? ucfirst($verificationStatus) }}
                    </span>

                    @if($profile->is_store_active)
                        <span class="sd-pill p-ok"><i></i>Toko Aktif</span>
                    @else
                        <span class="sd-pill p-no"><i></i>Toko Belum Aktif</span>
                    @endif
                </div>
            </div>

            <div class="sd-hero-actions">
                <a href="{{ Route::has('seller.products.create') ? route('seller.products.create') : '#' }}" class="sd-btn is-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Tambah Produk
                </a>

                <a href="{{ Route::has('seller.orders.index') ? route('seller.orders.index') : '#' }}" class="sd-btn">
                    Lihat Pesanan
                </a>
            </div>
        </div>

        @if($verificationStatus !== 'approved')
            <div class="sd-notice info">
                <div class="sd-notice-txt">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                    <span>Toko belum dapat diaktifkan sebelum verifikasi identitas disetujui Admin. Lengkapi pengajuan verifikasimu terlebih dahulu.</span>
                </div>
                <a href="{{ Route::has('seller.verification.show') ? route('seller.verification.show') : '#' }}">Buka Verifikasi Toko</a>
            </div>
        @elseif(!$profile->is_store_active)
            <div class="sd-notice warn">
                <div class="sd-notice-txt">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                    <span>Identitas tokomu sudah disetujui, tetapi toko masih belum aktif.</span>
                </div>
                <a href="{{ Route::has('seller.profile.edit') ? route('seller.profile.edit') : '#' }}">Buka Profil Toko</a>
            </div>
        @endif
    </section>

    {{-- ================= RINGKASAN ANGKA ================= --}}
    <section class="sd-kpis">

        <div class="sd-kpi">
            <div class="sd-kpi-top">
                <span class="l">Total Produk</span>
                <span class="sd-kpi-ico t-coral">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $cubeIcon }}"/></svg>
                </span>
            </div>
            <strong>{{ number_format($productStatistics['total']) }}</strong>
            <p>Seluruh produk milik toko</p>
        </div>

        <div class="sd-kpi">
            <div class="sd-kpi-top">
                <span class="l">Produk Aktif</span>
                <span class="sd-kpi-ico t-green">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <strong>{{ number_format($productStatistics['active']) }}</strong>
            <p>Produk yang tampil di katalog</p>
        </div>

        <div class="sd-kpi">
            <div class="sd-kpi-top">
                <span class="l">Pesanan Perlu Diproses</span>
                <span class="sd-kpi-ico t-amber">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $bagIcon }}"/></svg>
                </span>
            </div>
            <strong>{{ number_format($ordersNeedAction) }}</strong>
            <p>Pesanan berstatus dibayar atau diproses</p>
        </div>

        <div class="sd-kpi">
            <div class="sd-kpi-top">
                <span class="l">Pencairan Selesai</span>
                <span class="sd-kpi-ico t-violet">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
            </div>
            <strong class="sm">Rp{{ number_format((float) ($payouts['completed'] ?? 0), 0, ',', '.') }}</strong>
            <p>Total pencairan berstatus selesai</p>
        </div>

    </section>

    {{-- ================= RINGKASAN PRODUK & PESANAN ================= --}}
    <section class="sd-cols">

        <div class="sd-panel">
            <div class="sd-panel-head">
                <div>
                    <h2>Ringkasan Produk</h2>
                    <p>Status seluruh produk tokomu.</p>
                </div>
            </div>

            <div class="sd-panel-body">
                <div class="sd-bars">
                    @foreach([
                        'active'   => 'Produk Aktif',
                        'draft'    => 'Menunggu Pemeriksaan',
                        'inactive' => 'Produk Nonaktif',
                        'banned'   => 'Produk Diblokir',
                    ] as $status => $label)
                        @php
                            $count   = (int) $productStatistics[$status];
                            $percent = round(($count / $productTotal) * 100);
                        @endphp

                        <div>
                            <div class="sd-bar-row">
                                <span>{{ $label }}</span>
                                <b>{{ number_format($count) }}</b>
                            </div>
                            <div class="sd-bar-track">
                                <div class="sd-bar-fill {{ $productBarColors[$status] }}" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="sd-panel">
            <div class="sd-panel-head">
                <div>
                    <h2>Ringkasan Pesanan</h2>
                    <p>Jumlah pesanan berdasarkan status.</p>
                </div>
            </div>

            <div class="sd-panel-body">
                <div class="sd-list">
                    @forelse($orders as $status => $total)
                        <div class="sd-row">
                            <span class="sd-row-l">
                                <i style="background: {{ $orderDots[$status] ?? '#d0c6c2' }}"></i>
                                {{ $orderLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
                            </span>
                            <span class="sd-count">{{ number_format($total) }}</span>
                        </div>
                    @empty
                        <div class="sd-empty">
                            <div class="sd-empty-ico">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $bagIcon }}"/></svg>
                            </div>
                            <strong>Belum ada pesanan masuk</strong>
                            <p>Pesanan dari pembeli akan muncul di sini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </section>

    {{-- ================= PRODUK TERBARU ================= --}}
    <section id="produk-terbaru" class="sd-panel">

        <div class="sd-panel-head">
            <div>
                <h2>Produk Terbaru</h2>
                <p>Lima produk terakhir yang ditambahkan ke tokomu.</p>
            </div>

            @if(Route::has('seller.products.index'))
                <a href="{{ route('seller.products.index') }}" class="sd-link">
                    Lihat semua
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            @endif
        </div>

        <div class="sd-tablewrap">
            <table class="sd-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($latestProducts as $product)
                        <tr>
                            <td>
                                <div class="sd-prod">
                                    @if($product->primaryImage)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($product->primaryImage->image_path) }}"
                                             alt="{{ $product->name }}" class="sd-thumb" loading="lazy">
                                    @else
                                        <div class="sd-thumb-ph">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.41a2.25 2.25 0 013.182 0l2.909 2.91M3.75 21h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v13.5a1.5 1.5 0 001.5 1.5z"/></svg>
                                        </div>
                                    @endif

                                    <span class="sd-pname">{{ $product->name }}</span>
                                </div>
                            </td>

                            <td class="sd-muted">{{ $product->category?->name ?? '-' }}</td>

                            <td class="sd-price">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</td>

                            <td class="{{ $product->stock <= 0 ? 'sd-zero' : ($product->stock <= 5 ? 'sd-low' : 'sd-muted') }}">
                                {{ number_format($product->stock) }}
                            </td>

                            <td>
                                <span class="sd-pill {{ $productStatusColors[$product->status] ?? 'p-grey' }}">
                                    <i></i>{{ $productStatusLabels[$product->status] ?? ucfirst($product->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="sd-table-empty">
                                    <div class="sd-empty" style="padding:0">
                                        <div class="sd-empty-ico">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $cubeIcon }}"/></svg>
                                        </div>
                                        <strong>Belum Ada Produk</strong>
                                        <p>Produk yang kamu tambahkan akan tampil di sini.</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

@endsection