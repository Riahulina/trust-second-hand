
@extends('layouts.admin')

@section('title', 'Detail Pengguna')
@section('page_title', 'Detail Pengguna')
@section('page_subtitle', 'Informasi lengkap akun pengguna TrustMarket')

@section('content')
<style>
/* ==========================================================================
   MANAJEMEN PENGGUNA - HALAMAN SHOW / DETAIL
   ========================================================================== */
.um {
    --um-rose: #d92638;
    --um-rose-d: #b91c2c;
    --um-soft: #fff1f2;
    --um-hover: #fff6f7;
    --um-line: #f1e4e7;
    --um-ink: #1f2937;
    --um-mut: #6b7280;
    --um-faint: #9ca3af;

    display: grid;
    gap: 20px;
    font-family: 'Manrope', system-ui, sans-serif;
    color: var(--um-ink);
    -webkit-font-smoothing: antialiased;
}

.um, .um *, .um *::before, .um *::after {
    box-sizing: border-box;
}

.um svg {
    display: block;
    flex-shrink: 0;
}

.um a {
    text-decoration: none;
}

.um h1, .um h2, .um h3, .um p, .um dl, .um dd {
    margin: 0;
}

/* Animasi */
@keyframes um-rise {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: none; }
}

.um > * { animation: um-rise .4s ease both; }
.um > *:nth-child(2) { animation-delay: .04s; }
.um > *:nth-child(3) { animation-delay: .08s; }
.um > *:nth-child(4) { animation-delay: .12s; }
.um > *:nth-child(5) { animation-delay: .16s; }

@@media (prefers-reduced-motion: reduce) {
    .um > * { animation: none; }
}

/* Notifikasi */
.um-alert {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 16px;
    border-radius: 12px;
    font-size: .85rem;
    font-weight: 600;
    line-height: 1.5;
}

.um-alert svg {
    width: 18px;
    height: 18px;
    margin-top: 2px;
}

.um-alert.ok {
    background: #ecfdf3;
    color: #067647;
}

.um-alert.err {
    background: #fef3f2;
    color: #b42318;
}

.um-alert ul {
    margin: 4px 0 0;
    padding-left: 18px;
    font-weight: 500;
}

/* Ringkasan KPI */
.um-kpis {
    display: grid;
    gap: 16px;
    grid-template-columns: repeat(4, minmax(0, 1fr));
}

.um-kpis.three {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

.um-kpi {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px;
    background: #fff;
    border: 1px solid var(--um-line);
    border-radius: 16px;
}

.um-kpi-ico {
    width: 46px;
    height: 46px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 12px;
}

.um-kpi-ico svg {
    width: 22px;
    height: 22px;
}

.um-kpi-txt {
    min-width: 0;
}

.um-kpi-txt span {
    display: block;
    font-size: .78rem;
    font-weight: 600;
    line-height: 1.3;
    color: var(--um-mut);
}

.um-kpi-txt strong {
    display: block;
    margin-top: 3px;
    font-family: 'Sora', sans-serif;
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 1.15;
    letter-spacing: -0.02em;
}

.t-rose   { background: #fff1f2; color: #d92638; }
.t-green  { background: #ecfdf3; color: #067647; }
.t-blue   { background: #eff8ff; color: #175cd3; }
.t-amber  { background: #fffaeb; color: #b54708; }
.t-violet { background: #f4f3ff; color: #5925dc; }

/* Panel informasi */
.um-panel {
    background: #fff;
    border: 1px solid var(--um-line);
    border-radius: 16px;
    overflow: hidden;
}

.um-panel-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 18px 20px;
}

.um-panel-head h3 {
    font-family: 'Sora', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    letter-spacing: -0.01em;
}

.um-panel-head p {
    margin-top: 3px;
    font-size: .8rem;
    font-weight: 500;
    color: var(--um-mut);
}

.um-panel-body {
    padding: 0 20px 22px;
}

/* Tombol */
.um .um-btn.um-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 42px;
    padding: 0 18px;
    margin: 0;
    font: inherit;
    font-size: .85rem;
    font-weight: 700;
    line-height: 1;
    white-space: nowrap;
    cursor: pointer;
    background: #fff !important;
    color: #4b5563 !important;
    border: 1px solid #e9dfe2 !important;
    border-radius: 10px !important;
    box-shadow: none !important;
    transform: none !important;
    transition: background-color .15s ease, color .15s ease, border-color .15s ease;
}

.um .um-btn.um-btn svg {
    width: 17px;
    height: 17px;
}

.um .um-btn.um-btn:hover {
    background: var(--um-hover) !important;
    color: var(--um-rose-d) !important;
    transform: none !important;
}

.um .um-btn.um-btn:focus-visible {
    outline: 2px solid var(--um-rose);
    outline-offset: 2px;
}

.um .um-btn.um-btn.solid-danger {
    background: #b42318 !important;
    color: #fff !important;
    border-color: #b42318 !important;
}

.um .um-btn.um-btn.solid-danger:hover {
    background: #912018 !important;
    color: #fff !important;
    border-color: #912018 !important;
}

.um .um-btn.um-btn.solid-success {
    background: #067647 !important;
    color: #fff !important;
    border-color: #067647 !important;
}

.um .um-btn.um-btn.solid-success:hover {
    background: #05603a !important;
    color: #fff !important;
    border-color: #05603a !important;
}

.um .um-btn.um-btn.is-block {
    width: 100%;
}

/* Tombol kembali */
.um-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

/* Avatar */
.um-ava {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 10px;
    background: var(--um-soft);
    color: var(--um-rose-d);
    font-family: 'Sora', sans-serif;
    font-size: .9rem;
    font-weight: 700;
}

.um-ava.lg {
    width: 76px;
    height: 76px;
    border-radius: 18px;
    background: var(--um-rose);
    color: #fff;
    font-size: 1.8rem;
    box-shadow: 0 0 0 4px #fff;
}

/* Teks umum */
.um-sub {
    margin-top: 2px;
    font-size: .78rem;
    font-weight: 500;
    line-height: 1.3;
    color: var(--um-mut);
    word-break: break-all;
}

.um-muted { color: var(--um-mut); }
.um-faint { color: var(--um-faint); }

/* Label peran dan status */
.um-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    font-size: .74rem;
    font-weight: 700;
    line-height: 1;
    white-space: nowrap;
}

.um-pill i {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.p-admin  { background: #f4f3ff; color: #5925dc; }
.p-seller { background: #eff8ff; color: #175cd3; }
.p-buyer  { background: #fffaeb; color: #b54708; }
.p-on     { background: #ecfdf3; color: #067647; }
.p-off    { background: #fef3f2; color: #b42318; }
.p-warn   { background: #fffaeb; color: #b54708; }

/* Profil pengguna */
.um-hero {
    background: #fff;
    border: 1px solid var(--um-line);
    border-radius: 16px;
    overflow: hidden;
}

.um-hero-band {
    height: 92px;
    background: linear-gradient(120deg, #ffe4e6 0%, #fff1f2 55%, #fff8f8 100%);
}

.um-hero-body {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    padding: 0 24px 24px;
}

.um-hero-body .um-ava {
    margin-top: -38px;
}

.um-hero-info {
    flex: 1;
    min-width: 0;
    padding-top: 14px;
}

.um-hero-info h2 {
    font-family: 'Sora', sans-serif;
    font-size: 1.35rem;
    font-weight: 700;
    line-height: 1.25;
    letter-spacing: -0.02em;
}

.um-hero-info .um-sub {
    margin-top: 4px;
    font-size: .86rem;
}

.um-hero-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin-top: 14px;
}

.um-idtag {
    font-size: .76rem;
    font-weight: 700;
    color: var(--um-mut);
}

/* Kolom informasi */
.um-cols {
    display: grid;
    gap: 20px;
}

.um-cols.has-side {
    grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr);
}

.um-stack {
    display: grid;
    gap: 20px;
    align-content: start;
}

/* Detail akun dan toko */
.um-dl {
    display: grid;
    gap: 22px 24px;
    grid-template-columns: repeat(2, minmax(0, 1fr));
}

.um-cols:not(.has-side) .um-dl {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

.um-dl.one {
    grid-template-columns: minmax(0, 1fr) !important;
}

.um-dl dt {
    font-size: .68rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: #a09599;
}

.um-dl dd {
    margin-top: 6px;
    font-size: .9rem;
    font-weight: 600;
    line-height: 1.5;
    color: var(--um-ink);
    word-break: break-word;
}

.um-dl .wide {
    grid-column: 1 / -1;
}

.um-dl dd.soft {
    font-weight: 500;
    color: #4b5563;
}

.um-dl dd.um-faint {
    font-weight: 500;
    color: var(--um-faint);
}

/* Rating toko */
.um-rating {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.um-rating svg {
    width: 17px;
    height: 17px;
    color: #f79009;
}

/* Catatan status akun */
.um-note {
    font-size: .84rem;
    font-weight: 500;
    line-height: 1.55;
    color: var(--um-mut);
}

/* Responsif */
@@media (max-width: 1100px) {
    .um-kpis {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .um-cols.has-side {
        grid-template-columns: minmax(0, 1fr);
    }
}

@@media (max-width: 900px) {
    .um-cols:not(.has-side) .um-dl {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@@media (max-width: 640px) {
    .um-kpis,
    .um-kpis.three {
        grid-template-columns: minmax(0, 1fr);
    }

    .um-dl,
    .um-cols:not(.has-side) .um-dl {
        grid-template-columns: minmax(0, 1fr);
    }

    .um-hero-body {
        flex-direction: column;
        gap: 4px;
        padding: 0 18px 20px;
    }

    .um-hero-info {
        padding-top: 6px;
    }

    .um-panel-head {
        padding-left: 16px;
        padding-right: 16px;
    }

    .um-panel-body {
        padding: 0 16px 20px;
    }
}
</style>

@php
    $canManage = $user->role !== 'admin' && $user->id !== auth()->id();
    $seller    = $user->sellerProfile;
    $hasSide   = $seller || $canManage;

    $roleLabel = match ($user->role) {
        'admin'  => 'Admin',
        'seller' => 'Penjual',
        default  => 'Pembeli',
    };
    $roleClass = match ($user->role) {
        'admin'  => 'p-admin',
        'seller' => 'p-seller',
        default  => 'p-buyer',
    };

    $kpis = [
        ['label' => 'Transaksi sebagai Pembeli', 'value' => $details['transactions_as_buyer'],  'tone' => 't-amber',
         'icon' => 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z'],
        ['label' => 'Transaksi sebagai Penjual', 'value' => $details['transactions_as_seller'], 'tone' => 't-blue',
         'icon' => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9'],
        ['label' => 'Laporan Diterima',          'value' => $details['reports_received'],      'tone' => 't-rose',
         'icon' => 'M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5'],
    ];
@endphp

<div class="um">

    {{-- Tombol kembali --}}
    <div class="um-top">
        <a href="{{ route('admin.users.index') }}" class="um-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Kembali ke Pengguna
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="um-alert ok">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="um-alert err">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
            <div>
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Profil --}}
    <div class="um-hero">
        <div class="um-hero-band"></div>
        <div class="um-hero-body">
            <div class="um-ava lg">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>

            <div class="um-hero-info">
                <h2>{{ $user->name }}</h2>
                <p class="um-sub">{{ $user->email }}</p>

                <div class="um-hero-meta">
                    <span class="um-pill {{ $roleClass }}">{{ $roleLabel }}</span>

                    @if($user->is_active)
                        <span class="um-pill p-on"><i></i>Akun Aktif</span>
                    @else
                        <span class="um-pill p-off"><i></i>Akun Nonaktif</span>
                    @endif

                    @if($user->email_verified_at)
                        <span class="um-pill p-on">Email terverifikasi</span>
                    @else
                        <span class="um-pill p-warn">Email belum terverifikasi</span>
                    @endif

                    <span class="um-idtag">ID #{{ $user->id }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan aktivitas --}}
    <div class="um-kpis three">
        @foreach($kpis as $kpi)
            <div class="um-kpi">
                <span class="um-kpi-ico {{ $kpi['tone'] }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $kpi['icon'] }}"/></svg>
                </span>
                <div class="um-kpi-txt">
                    <span>{{ $kpi['label'] }}</span>
                    <strong>{{ number_format($kpi['value']) }}</strong>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Detail --}}
    <div class="um-cols {{ $hasSide ? 'has-side' : '' }}">

        {{-- Informasi akun --}}
        <div class="um-panel">
            <div class="um-panel-head">
                <div>
                    <h3>Informasi Akun</h3>
                    <p>Data dasar akun pengguna.</p>
                </div>
            </div>

            <div class="um-panel-body">
                <dl class="um-dl">
                    <div>
                        <dt>Nama Lengkap</dt>
                        <dd>{{ $user->name }}</dd>
                    </div>

                    <div>
                        <dt>Email</dt>
                        <dd>{{ $user->email }}</dd>
                    </div>

                    <div>
                        <dt>Nomor Telepon</dt>
                        <dd class="{{ $user->phone ? '' : 'um-faint' }}">{{ $user->phone ?: 'Belum diisi' }}</dd>
                    </div>

                    <div>
                        <dt>Peran Pengguna</dt>
                        <dd>{{ $roleLabel }}</dd>
                    </div>

                    <div>
                        <dt>Tanggal Bergabung</dt>
                        <dd>{{ $user->created_at?->locale('id')->translatedFormat('d F Y, H:i') ?? '-' }}</dd>
                    </div>

                    <div>
                        <dt>Verifikasi Email</dt>
                        <dd>
                            @if($user->email_verified_at)
                                <span style="color:#067647">Terverifikasi</span>
                                <span class="um-sub" style="display:block;font-weight:500">
                                    {{ $user->email_verified_at->locale('id')->translatedFormat('d F Y, H:i') }}
                                </span>
                            @else
                                <span style="color:#b54708">Belum terverifikasi</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Kolom samping: toko + pengaturan status --}}
        @if($hasSide)
            <div class="um-stack">

                @if($seller)
                    <div class="um-panel">
                        <div class="um-panel-head">
                            <div>
                                <h3>Informasi Toko</h3>
                                <p>Toko yang terhubung dengan akun penjual ini.</p>
                            </div>
                        </div>

                        <div class="um-panel-body">
                            <dl class="um-dl one">
                                <div>
                                    <dt>Nama Toko</dt>
                                    <dd class="{{ $seller->store_name ? '' : 'um-faint' }}">{{ $seller->store_name ?: 'Belum diisi' }}</dd>
                                </div>

                                <div>
                                    <dt>Kota</dt>
                                    <dd class="{{ $seller->city ? '' : 'um-faint' }}">{{ $seller->city ?: 'Belum diisi' }}</dd>
                                </div>

                                <div>
                                    <dt>Status Toko</dt>
                                    <dd>
                                        @if($seller->is_store_active)
                                            <span class="um-pill p-on"><i></i>Aktif</span>
                                        @else
                                            <span class="um-pill p-off"><i></i>Nonaktif</span>
                                        @endif
                                    </dd>
                                </div>

                                <div>
                                    <dt>Rating Toko</dt>
                                    <dd>
                                        <span class="um-rating">
                                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z"/></svg>
                                            {{ number_format((float) $seller->rating_average, 1) }}
                                        </span>
                                        <span class="um-muted" style="font-weight:500;font-size:.82rem">
                                            ({{ $seller->rating_count }} ulasan)
                                        </span>
                                    </dd>
                                </div>

                                <div>
                                    <dt>Deskripsi Toko</dt>
                                    <dd class="soft {{ $seller->description ? '' : 'um-faint' }}">{{ $seller->description ?: 'Belum ada deskripsi toko.' }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                @endif

                @if($canManage)
                    <div class="um-panel">
                        <div class="um-panel-head">
                            <div>
                                <h3>Status Akun</h3>
                                <p>Aktifkan atau nonaktifkan akun ini.</p>
                            </div>
                        </div>

                        <div class="um-panel-body">
                            @if($user->is_active)
                                <span class="um-pill p-on"><i></i>Akun sedang aktif</span>
                                <p class="um-note" style="margin:12px 0 16px">
                                    Pengguna dapat menggunakan akun sesuai hak aksesnya.
                                </p>

                                <form action="{{ route('admin.users.deactivate', $user->id) }}" method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menonaktifkan akun ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="um-btn is-block solid-danger">Nonaktifkan Akun</button>
                                </form>
                            @else
                                <span class="um-pill p-off"><i></i>Akun sedang nonaktif</span>
                                <p class="um-note" style="margin:12px 0 16px">
                                    Pengguna tidak dapat menggunakan akun yang dinonaktifkan.
                                </p>

                                <form action="{{ route('admin.users.activate', $user->id) }}" method="POST"
                                      onsubmit="return confirm('Aktifkan kembali akun pengguna ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="um-btn is-block solid-success">Aktifkan Kembali</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endif

            </div>
        @endif

    </div>

</div>
@endsection