@extends('layouts.base')

@section('title', 'Pilih Jenis Akun')

@section('body')
<div class="ch">
    <div class="ch-container">

        <a href="{{ route('landing') }}" class="ch-brand ch-in" style="--d:.05s">
            <span class="ch-mark">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
            </span>
            <span class="ch-name">Trust<b>Market</b></span>
        </a>

        <div class="ch-heading ch-in" style="--d:.15s">
            <span class="ch-pill"><i></i> Gabung bersama kami</span>
            <h1>Buat Akun TRUSTMARKET</h1>
            <p>Pilih jenis akun yang sesuai dengan kebutuhanmu untuk mulai menggunakan TRUSTMARKET.</p>
        </div>

        <div class="ch-options">

            {{-- PEMBELI --}}
            <a href="{{ route('register.buyer') }}" class="ch-card ch-buyer ch-in" style="--d:.25s">
                <div class="ch-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"/>
                        <circle cx="20" cy="21" r="1"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>
                </div>

                <span class="ch-label">Untuk pembeli</span>
                <h2>Saya ingin Belanja</h2>
                <p>Temukan berbagai barang bekas pilihan, bandingkan produk, dan lakukan transaksi dengan lebih nyaman.</p>

                <ul>
                    <li><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 12.75l6 6 9-13.5"/></svg></i>Cek kondisi barang sebelum membeli</li>
                    <li><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 12.75l6 6 9-13.5"/></svg></i>Pantau pesanan dari akunmu</li>
                </ul>

                <span class="ch-cta">
                    Daftar sebagai Pembeli
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                </span>
            </a>

            {{-- PENJUAL --}}
            <a href="{{ route('register.seller') }}" class="ch-card ch-seller ch-in" style="--d:.35s">
                <div class="ch-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10h18l-1.5-7h-15L3 10Z"/>
                        <path d="M5 10v11h14V10"/>
                        <path d="M9 21v-7h6v7"/>
                        <path d="M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/>
                    </svg>
                </div>

                <span class="ch-label">Untuk penjual</span>
                <h2>Saya ingin Berjualan</h2>
                <p>Buat toko sendiri, tampilkan produk bekas, dan kelola aktivitas penjualan melalui satu akun.</p>

                <ul>
                    <li><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 12.75l6 6 9-13.5"/></svg></i>Identitas toko diverifikasi Admin</li>
                    <li><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 12.75l6 6 9-13.5"/></svg></i>Kelola produk dan pesanan di Seller Center</li>
                </ul>

                <span class="ch-cta">
                    Daftar sebagai Penjual
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                </span>
            </a>

        </div>

        <div class="ch-login ch-in" style="--d:.45s">
            Sudah memiliki akun?
            <a href="{{ route('login') }}">Masuk di sini</a>
        </div>

        <p class="ch-footer ch-in" style="--d:.5s">
            &copy; {{ date('Y') }} TRUSTMARKET. Marketplace Barang Bekas.
        </p>
    </div>
</div>
@endsection

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
.ch {
    --red: #D9484E; --red-d: #C93A40; --red-soft: #FFF1F1; --red-line: #F8D4D5;
    --pur: #7C5CE0; --pur-soft: #F3EFFD; --pur-line: #DDD2F6;
    --ink: #1F2530; --mut: #6B7280;
    min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 44px 20px;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    color: var(--ink); -webkit-font-smoothing: antialiased;
    background: linear-gradient(135deg, #FFF4F3 0%, #FCEEF3 50%, #F3EFFD 100%);
}
.ch, .ch *, .ch *::before, .ch *::after { box-sizing: border-box; }
.ch a { text-decoration: none; color: inherit; }
.ch h1, .ch h2, .ch p, .ch ul { margin: 0; }
.ch svg { display: block; }
.ch-container { width: 100%; max-width: 760px; }

@@keyframes chUp { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }
.ch-in { opacity: 0; animation: chUp .7s cubic-bezier(.2,.7,.2,1) forwards; animation-delay: var(--d, 0s); }

.ch-brand { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 34px; }
.ch-mark { width: 42px; height: 42px; display: grid; place-items: center; border-radius: 12px; color: #fff; background: var(--red); }
.ch-mark svg { width: 22px; height: 22px; }
.ch-name { font-family: 'Lora', Georgia, serif; font-size: 1.55rem; font-weight: 700; letter-spacing: -0.01em; }
.ch-name b { color: var(--red); font-weight: 700; }

.ch-heading { text-align: center; margin-bottom: 32px; }
.ch-pill { display: inline-flex; align-items: center; gap: 9px; padding: 8px 16px; border-radius: 999px; font-size: .76rem; font-weight: 700; color: var(--red); background: #fff; border: 1px solid var(--red-line); }
.ch-pill i { width: 8px; height: 8px; border-radius: 50%; background: var(--red); animation: chPulse 2s ease-in-out infinite; }
@@keyframes chPulse { 0%,100% { box-shadow: 0 0 0 0 rgba(217,72,78,.5); } 50% { box-shadow: 0 0 0 7px rgba(217,72,78,0); } }
.ch-heading h1 { margin-top: 18px; font-family: 'Lora', Georgia, serif; font-size: clamp(1.8rem, 4vw, 2.4rem); font-weight: 700; line-height: 1.25; letter-spacing: -0.02em; color: #2A1B2E; }
.ch-heading p { max-width: 480px; margin: 12px auto 0; font-size: .94rem; line-height: 1.8; color: #5B5164; }

.ch-options { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
.ch-card { display: flex; flex-direction: column; padding: 28px; border: 1.5px solid #F1E4E8; border-radius: 22px; background: #fff; box-shadow: 0 24px 40px -32px rgba(80,40,90,.45); transition: transform .25s, border-color .25s, box-shadow .25s; }
.ch-card:hover { transform: translateY(-6px); }
.ch-buyer:hover { border-color: var(--red-line); box-shadow: 0 30px 44px -30px rgba(217,72,78,.65); }
.ch-seller:hover { border-color: var(--pur-line); box-shadow: 0 30px 44px -30px rgba(124,92,224,.6); }
.ch-card:focus-visible { outline: 3px solid var(--red-line); outline-offset: 3px; }

.ch-icon { width: 56px; height: 56px; display: grid; place-items: center; border-radius: 16px; transition: all .25s; }
.ch-icon svg { width: 28px; height: 28px; }
.ch-buyer .ch-icon { color: var(--red); background: var(--red-soft); }
.ch-seller .ch-icon { color: var(--pur); background: var(--pur-soft); }
.ch-buyer:hover .ch-icon { color: #fff; background: var(--red); }
.ch-seller:hover .ch-icon { color: #fff; background: var(--pur); }

.ch-label { display: block; margin-top: 22px; font-size: .7rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
.ch-buyer .ch-label { color: var(--red); } .ch-seller .ch-label { color: var(--pur); }
.ch-card h2 { margin-top: 8px; font-family: 'Lora', Georgia, serif; font-size: 1.4rem; font-weight: 700; line-height: 1.25; }
.ch-card > p { margin-top: 10px; font-size: .86rem; line-height: 1.75; color: var(--mut); }

.ch-card ul { margin-top: 18px !important; padding: 0; list-style: none; display: grid; gap: 10px; }
.ch-card li { display: flex; align-items: center; gap: 10px; font-size: .82rem; font-weight: 600; color: #3B3344; }
.ch-card li i { width: 20px; height: 20px; flex-shrink: 0; display: grid; place-items: center; border-radius: 50%; color: #fff; background: #1F9D55; }
.ch-card li i svg { width: 10px; height: 10px; }

.ch-cta { display: flex; align-items: center; justify-content: center; gap: 9px; margin-top: auto; padding: 14px 18px; border-radius: 12px; font-size: .88rem; font-weight: 700; color: #fff; transition: background .15s, box-shadow .15s; }
.ch-card ul + .ch-cta { margin-top: 24px; }
.ch-cta svg { width: 18px; height: 18px; transition: transform .15s; }
.ch-card:hover .ch-cta svg { transform: translateX(4px); }
.ch-buyer .ch-cta { background: var(--red); }
.ch-seller .ch-cta { background: var(--pur); }
.ch-buyer:hover .ch-cta { background: var(--red-d); box-shadow: 0 14px 24px -14px rgba(217,72,78,.95); }
.ch-seller:hover .ch-cta { background: #6A49D0; box-shadow: 0 14px 24px -14px rgba(124,92,224,.95); }

.ch-login { margin-top: 28px; text-align: center; font-size: .88rem; color: var(--mut); }
.ch-login a { margin-left: 4px; font-weight: 700; color: var(--red); }
.ch-login a:hover { text-decoration: underline; }
.ch-footer { margin-top: 20px; text-align: center; font-size: .74rem; color: #9CA3AF; }

@@media (max-width: 680px) {
    .ch { padding: 30px 16px; align-items: flex-start; }
    .ch-options { grid-template-columns: 1fr; }
    .ch-card { padding: 24px 22px; }
    .ch-brand { margin-bottom: 26px; }
}
@@media (prefers-reduced-motion: reduce) {
    .ch-in { opacity: 1; animation: none; }
    .ch-pill i { animation: none; }
    .ch-card { transition: none; }
}
</style>
@endpush