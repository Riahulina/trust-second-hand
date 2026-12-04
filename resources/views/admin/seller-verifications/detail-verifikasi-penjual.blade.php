@extends('layouts.admin')

@section('title', 'Detail Verifikasi Penjual')
@section('page_title', 'Detail Verifikasi')
@section('page_subtitle', 'Periksa informasi dan dokumen sebelum memberi keputusan')

@section('content')
<style>
/* ==========================================================================
   VERIFIKASI PENJUAL - DETAIL
   Nama class sengaja tidak memakai kata "card", "stat", atau "box" supaya
   tidak kena aturan global layout (penyebab border bertumpuk).
   ========================================================================== */
[x-cloak] { display: none !important; }

.sv {
    --sv-rose: #d92638;
    --sv-rose-d: #b91c2c;
    --sv-soft: #fff1f2;
    --sv-hover: #fff6f7;
    --sv-line: #f1e4e7;
    --sv-ink: #1f2937;
    --sv-mut: #6b7280;
    --sv-faint: #9ca3af;

    display: grid; gap: 20px;
    font-family: 'Manrope', system-ui, sans-serif; color: var(--sv-ink);
    -webkit-font-smoothing: antialiased;
}
.sv, .sv *, .sv *::before, .sv *::after { box-sizing: border-box; }
.sv svg { display: block; flex-shrink: 0; }
.sv a { text-decoration: none; }
.sv h1, .sv h2, .sv h3, .sv h4, .sv p, .sv dl, .sv dd { margin: 0; }

@keyframes sv-rise { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
.sv > * { animation: sv-rise .4s ease both; }
.sv > *:nth-child(2) { animation-delay: .04s; }
.sv > *:nth-child(3) { animation-delay: .08s; }
.sv > *:nth-child(4) { animation-delay: .12s; }
.sv > *:nth-child(5) { animation-delay: .16s; }
@@media (prefers-reduced-motion: reduce) { .sv > * { animation: none; } }

/* ---------- ALERT ---------- */
.sv-alert { display: flex; align-items: flex-start; gap: 10px; padding: 12px 16px; border-radius: 12px; font-size: .85rem; font-weight: 600; line-height: 1.5; }
.sv-alert svg { width: 18px; height: 18px; margin-top: 2px; }
.sv-alert.ok  { background: #ecfdf3; color: #067647; }
.sv-alert.err { background: #fef3f2; color: #b42318; }
.sv-alert ul { margin: 4px 0 0; padding-left: 18px; font-weight: 500; }

/* ---------- PANEL ---------- */
.sv-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
.sv-panel { background: #fff; border: 1px solid var(--sv-line); border-radius: 16px; overflow: hidden; }
.sv-panel-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 18px 20px; }
.sv-panel-head h3 { font-family: 'Sora', sans-serif; font-size: 1rem; font-weight: 700; letter-spacing: -0.01em; }
.sv-panel-head p { margin-top: 3px; font-size: .8rem; font-weight: 500; color: var(--sv-mut); }
.sv-panel-body { padding: 0 20px 22px; }

/* ---------- TOMBOL (melawan aturan global button[type=submit] di layout) ---------- */
.sv .sv-btn.sv-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    height: 42px; padding: 0 18px; margin: 0;
    font: inherit; font-size: .85rem; font-weight: 700; line-height: 1; white-space: nowrap; cursor: pointer;
    background: #fff !important; color: #4b5563 !important;
    border: 1px solid #e9dfe2 !important; border-radius: 10px !important;
    box-shadow: none !important; transform: none !important;
    transition: background-color .15s ease, color .15s ease, border-color .15s ease;
}
.sv .sv-btn.sv-btn svg { width: 16px; height: 16px; }
.sv .sv-btn.sv-btn:hover { background: var(--sv-hover) !important; color: var(--sv-rose-d) !important; transform: none !important; }
.sv .sv-btn.sv-btn:focus-visible { outline: 2px solid var(--sv-rose); outline-offset: 2px; }
.sv .sv-btn.sv-btn.is-sm { height: 36px; padding: 0 14px; font-size: .78rem; border-radius: 8px !important; }

.sv .sv-btn.sv-btn.solid-ok { background: #067647 !important; color: #fff !important; border-color: #067647 !important; }
.sv .sv-btn.sv-btn.solid-ok:hover { background: #05603a !important; color: #fff !important; border-color: #05603a !important; }
.sv .sv-btn.sv-btn.solid-no { background: #b42318 !important; color: #fff !important; border-color: #b42318 !important; }
.sv .sv-btn.sv-btn.solid-no:hover { background: #912018 !important; color: #fff !important; border-color: #912018 !important; }
.sv .sv-btn.sv-btn.solid-rev { background: #175cd3 !important; color: #fff !important; border-color: #175cd3 !important; }
.sv .sv-btn.sv-btn.solid-rev:hover { background: #1849a9 !important; color: #fff !important; border-color: #1849a9 !important; }

/* ---------- PILL ---------- */
.sv-pill { display: inline-flex; align-items: center; gap: 6px; padding: 6px 13px; border-radius: 999px; font-size: .78rem; font-weight: 700; line-height: 1; white-space: nowrap; }
.sv-pill i { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
.p-wait { background: #fffaeb; color: #b54708; }
.p-ok   { background: #ecfdf3; color: #067647; }
.p-no   { background: #fef3f2; color: #b42318; }
.p-rev  { background: #eff8ff; color: #175cd3; }

/* ---------- PROFIL RINGKAS ---------- */
.sv-hero { display: flex; align-items: center; gap: 16px; padding: 20px; }
.sv-ava { width: 56px; height: 56px; flex-shrink: 0; display: grid; place-items: center; border-radius: 14px; background: var(--sv-rose); color: #fff; font-family: 'Sora', sans-serif; font-size: 1.35rem; font-weight: 700; }
.sv-hero-info { flex: 1; min-width: 0; }
.sv-eyebrow { font-size: .72rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--sv-faint); }
.sv-hero-info h2 { margin-top: 3px; font-family: 'Sora', sans-serif; font-size: 1.2rem; font-weight: 700; line-height: 1.25; letter-spacing: -0.02em; }
.sv-sub { margin-top: 3px; font-size: .84rem; font-weight: 500; line-height: 1.4; color: var(--sv-mut); word-break: break-word; }

/* ---------- DETAIL DATA ---------- */
.sv-cols { display: grid; gap: 20px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
.sv-dl { display: grid; gap: 20px 24px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
.sv-dl dt { font-size: .68rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #a09599; }
.sv-dl dd { margin-top: 6px; font-size: .9rem; font-weight: 600; line-height: 1.5; color: var(--sv-ink); word-break: break-word; }
.sv-dl dd.mono { letter-spacing: .04em; font-variant-numeric: tabular-nums; }
.sv-dl .wide { grid-column: 1 / -1; }

/* ---------- DOKUMEN (tile polos tanpa border, supaya tidak garis dalam garis) ---------- */
.sv-docs { display: grid; gap: 16px; grid-template-columns: repeat(3, minmax(0, 1fr)); }
.sv-doc { display: flex; flex-direction: column; padding: 16px; border-radius: 14px; background: #fcf8f9; }
.sv-doc h4 { font-size: .9rem; font-weight: 700; }
.sv-doc p.d { margin-top: 3px; font-size: .78rem; font-weight: 500; color: var(--sv-mut); }
.sv-doc-body { flex: 1; display: flex; flex-direction: column; justify-content: flex-end; margin-top: 14px; }
.sv-thumb { position: relative; display: block; overflow: hidden; border-radius: 10px; background: #fff; }
.sv-thumb img { display: block; width: 100%; height: 220px; object-fit: contain; transition: transform .25s ease; }
.sv-thumb:hover img { transform: scale(1.03); }
.sv-thumb-tag { position: absolute; right: 8px; bottom: 8px; display: inline-flex; align-items: center; gap: 5px; padding: 6px 10px; border-radius: 8px; background: rgba(31, 37, 48, .78); color: #fff; font-size: .7rem; font-weight: 700; opacity: 0; transition: opacity .2s ease; }
.sv-thumb-tag svg { width: 13px; height: 13px; }
.sv-thumb:hover .sv-thumb-tag, .sv-thumb:focus-visible .sv-thumb-tag { opacity: 1; }
.sv-missing { display: grid; place-items: center; height: 120px; border-radius: 10px; background: #fff; font-size: .8rem; font-weight: 600; color: var(--sv-faint); text-align: center; padding: 0 12px; }
.sv-missing.bad { color: #b42318; }

/* ---------- CATATAN ---------- */
.sv-note { padding: 18px 20px; border-radius: 16px; background: #fffaeb; }
.sv-note h3 { font-family: 'Sora', sans-serif; font-size: .95rem; font-weight: 700; color: #93370d; }
.sv-note p { margin-top: 8px; font-size: .87rem; font-weight: 500; line-height: 1.65; color: #7a2e0e; white-space: pre-line; }

/* ---------- KEPUTUSAN ---------- */
.sv-choices { display: grid; gap: 12px; grid-template-columns: repeat(3, minmax(0, 1fr)); }
.sv-choice {
    display: flex; align-items: center; gap: 12px; padding: 14px 16px; text-align: left; cursor: pointer;
    border: 1px solid var(--sv-line); border-radius: 12px; background: #fff; font: inherit; color: var(--sv-ink);
    transition: background-color .15s ease, border-color .15s ease;
}
.sv-choice:hover { background: #fffafb; }
.sv-choice:focus-visible { outline: 2px solid var(--sv-rose); outline-offset: 2px; }
.sv-choice-ico { width: 38px; height: 38px; flex-shrink: 0; display: grid; place-items: center; border-radius: 10px; }
.sv-choice-ico svg { width: 20px; height: 20px; }
.sv-choice strong { display: block; font-size: .88rem; font-weight: 700; line-height: 1.3; }
.sv-choice small { display: block; margin-top: 2px; font-size: .74rem; font-weight: 500; line-height: 1.35; color: var(--sv-mut); }
.sv-choice.is-ok.on  { border-color: #75e0a7; background: #f6fef9; }
.sv-choice.is-no.on  { border-color: #fda29b; background: #fffbfa; }
.sv-choice.is-rev.on { border-color: #84caff; background: #f5faff; }
.c-ok  { background: #ecfdf3; color: #067647; }
.c-no  { background: #fef3f2; color: #b42318; }
.c-rev { background: #eff8ff; color: #175cd3; }

.sv-form { margin-top: 20px; }
.sv-form h4 { font-family: 'Sora', sans-serif; font-size: .95rem; font-weight: 700; }
.sv-form p.hint { margin-top: 4px; font-size: .8rem; font-weight: 500; line-height: 1.5; color: var(--sv-mut); }
.sv-textarea {
    display: block; width: 100%; margin-top: 12px; padding: 12px 14px; resize: vertical; min-height: 96px;
    border: 1px solid #e9dfe2; border-radius: 10px; background: #fff; outline: none;
    font: inherit; font-size: .875rem; font-weight: 500; line-height: 1.55; color: var(--sv-ink);
    transition: border-color .15s ease, box-shadow .15s ease;
}
.sv-textarea::placeholder { color: #a39ba0; }
.sv-textarea:focus { border-color: var(--sv-rose); box-shadow: 0 0 0 3px rgba(217, 38, 56, .12); }
.sv-form .sv-btn { margin-top: 14px; }

.sv-done { display: flex; align-items: flex-start; gap: 14px; padding: 20px; }
.sv-done-ico { width: 40px; height: 40px; flex-shrink: 0; display: grid; place-items: center; border-radius: 10px; background: #f2f4f7; color: #475467; }
.sv-done-ico svg { width: 20px; height: 20px; }
.sv-done h3 { font-family: 'Sora', sans-serif; font-size: 1rem; font-weight: 700; }
.sv-done p { margin-top: 4px; font-size: .85rem; font-weight: 500; line-height: 1.6; color: var(--sv-mut); }

/* ---------- RESPONSIF ---------- */
@@media (max-width: 1100px) {
    .sv-docs { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .sv-choices { grid-template-columns: minmax(0, 1fr); }
}
@@media (max-width: 900px) { .sv-cols { grid-template-columns: minmax(0, 1fr); } }
@@media (max-width: 640px) {
    .sv-docs { grid-template-columns: minmax(0, 1fr); }
    .sv-dl { grid-template-columns: minmax(0, 1fr); }
    .sv-hero { flex-wrap: wrap; padding: 16px; }
    .sv-panel-head { padding-left: 16px; padding-right: 16px; }
    .sv-panel-body { padding: 0 16px 20px; }
}
</style>

@php
    $seller    = $verification->sellerProfile;
    $account   = $seller?->user;
    $isPending = $verification->status === 'pending';

    $statusMap = [
        'pending'  => ['Menunggu Pemeriksaan', 'p-wait'],
        'approved' => ['Disetujui', 'p-ok'],
        'rejected' => ['Ditolak', 'p-no'],
    ];
    [$statusLabel, $statusClass] = $statusMap[$verification->status] ?? ['Perlu Perbaikan', 'p-rev'];

    $arrowIcon = 'M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25';
@endphp

<div class="sv">

    {{-- Tombol kembali --}}
    <div class="sv-top">
        <a href="{{ route('admin.seller-verifications.index') }}" class="sv-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Kembali ke Daftar
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="sv-alert ok">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="sv-alert err">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
            <div>
                <p>Periksa kembali data berikut:</p>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Ringkasan pengajuan --}}
    <div class="sv-panel">
        <div class="sv-hero">
            <div class="sv-ava">{{ mb_strtoupper(mb_substr($account?->name ?? '?', 0, 1)) }}</div>

            <div class="sv-hero-info">
                <p class="sv-eyebrow">Pengajuan #{{ $verification->id }}</p>
                <h2>{{ $account?->name ?? 'Pengguna tidak ditemukan' }}</h2>
                <p class="sv-sub">
                    {{ $seller?->store_name ?? 'Nama toko belum tersedia' }}
                    @if($seller?->city) &middot; {{ $seller->city }} @endif
                </p>
            </div>

            <span class="sv-pill {{ $statusClass }}"><i></i>{{ $statusLabel }}</span>
        </div>
    </div>

    {{-- Informasi akun & identitas --}}
    <div class="sv-cols">

        <div class="sv-panel">
            <div class="sv-panel-head">
                <div>
                    <h3>Informasi Akun Penjual</h3>
                    <p>Data akun dan toko yang mengajukan.</p>
                </div>
            </div>

            <div class="sv-panel-body">
                <dl class="sv-dl">
                    <div>
                        <dt>Nama Akun</dt>
                        <dd>{{ $account?->name ?? '-' }}</dd>
                    </div>

                    <div>
                        <dt>Email</dt>
                        <dd>{{ $account?->email ?? '-' }}</dd>
                    </div>

                    <div>
                        <dt>Nama Toko</dt>
                        <dd>{{ $seller?->store_name ?? '-' }}</dd>
                    </div>

                    <div>
                        <dt>Kota</dt>
                        <dd>{{ $seller?->city ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="sv-panel">
            <div class="sv-panel-head">
                <div>
                    <h3>Informasi Identitas</h3>
                    <p>Data yang tertera pada dokumen pengajuan.</p>
                </div>
            </div>

            <div class="sv-panel-body">
                <dl class="sv-dl">
                    <div>
                        <dt>Nama Sesuai Identitas</dt>
                        <dd>{{ $verification->full_name }}</dd>
                    </div>

                    <div>
                        <dt>Nomor Identitas</dt>
                        <dd class="mono">{{ $verification->identity_number }}</dd>
                    </div>

                    <div>
                        <dt>Tanggal Pengajuan</dt>
                        <dd>{{ $verification->submitted_at?->locale('id')->translatedFormat('d F Y, H:i') ?? '-' }}</dd>
                    </div>

                    @if($verification->reviewed_at)
                        <div>
                            <dt>Tanggal Pemeriksaan</dt>
                            <dd>{{ $verification->reviewed_at->locale('id')->translatedFormat('d F Y, H:i') }}</dd>
                        </div>

                        <div class="wide">
                            <dt>Diperiksa Oleh</dt>
                            <dd>{{ $verification->reviewer?->name ?? '-' }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>

    </div>

    {{-- Dokumen --}}
    <div class="sv-panel">
        <div class="sv-panel-head">
            <div>
                <h3>Dokumen Pengajuan</h3>
                <p>Periksa kesesuaian dokumen dengan informasi identitas penjual.</p>
            </div>
        </div>

        <div class="sv-panel-body">
            <div class="sv-docs">

                {{-- Foto KTP --}}
                <div class="sv-doc">
                    <h4>Foto KTP</h4>
                    <p class="d">Dokumen identitas utama penjual.</p>

                    <div class="sv-doc-body">
                        @if($verification->id_card_path)
                            <a href="{{ route('admin.seller-verifications.document', [$verification->id, 'id_card']) }}"
                               target="_blank" rel="noopener" class="sv-thumb" aria-label="Buka foto KTP ukuran penuh">
                                <img src="{{ route('admin.seller-verifications.document', [$verification->id, 'id_card']) }}"
                                     alt="Foto KTP Penjual" loading="lazy">
                                <span class="sv-thumb-tag">
                                    Ukuran penuh
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $arrowIcon }}"/></svg>
                                </span>
                            </a>
                        @else
                            <div class="sv-missing bad">Foto KTP belum tersedia.</div>
                        @endif
                    </div>
                </div>

                {{-- Foto Selfie --}}
                <div class="sv-doc">
                    <h4>Foto Selfie</h4>
                    <p class="d">Foto diri untuk pemeriksaan identitas.</p>

                    <div class="sv-doc-body">
                        @if($verification->selfie_path)
                            <a href="{{ route('admin.seller-verifications.document', [$verification->id, 'selfie']) }}"
                               target="_blank" rel="noopener" class="sv-thumb" aria-label="Buka foto selfie ukuran penuh">
                                <img src="{{ route('admin.seller-verifications.document', [$verification->id, 'selfie']) }}"
                                     alt="Foto Selfie Penjual" loading="lazy">
                                <span class="sv-thumb-tag">
                                    Ukuran penuh
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $arrowIcon }}"/></svg>
                                </span>
                            </a>
                        @else
                            <div class="sv-missing">Foto selfie tidak disertakan.</div>
                        @endif
                    </div>
                </div>

                {{-- Dokumen tambahan --}}
                <div class="sv-doc">
                    <h4>Dokumen Tambahan</h4>
                    <p class="d">Dokumen pendukung jika tersedia.</p>

                    <div class="sv-doc-body">
                        @if($verification->extra_document_path)
                            <a href="{{ route('admin.seller-verifications.document', [$verification->id, 'extra']) }}"
                               target="_blank" rel="noopener" class="sv-btn is-sm">
                                Lihat Dokumen
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $arrowIcon }}"/></svg>
                            </a>
                        @else
                            <div class="sv-missing">Tidak disertakan.</div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Catatan admin sebelumnya --}}
    @if($verification->admin_note)
        <div class="sv-note">
            <h3>Catatan Admin</h3>
            <p>{{ $verification->admin_note }}</p>
        </div>
    @endif

    {{-- Keputusan admin --}}
    @if($isPending)
        <div class="sv-panel" x-data="{ mode: null }">
            <div class="sv-panel-head">
                <div>
                    <h3>Keputusan Verifikasi</h3>
                    <p>Pilih tindakan berdasarkan hasil pemeriksaan dokumen penjual.</p>
                </div>
            </div>

            <div class="sv-panel-body">

                <div class="sv-choices">
                    <button type="button" class="sv-choice is-ok" :class="{ 'on': mode === 'approve' }"
                            @click="mode = (mode === 'approve') ? null : 'approve'">
                        <span class="sv-choice-ico c-ok">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <span>
                            <strong>Setujui</strong>
                            <small>Dokumen sesuai dan valid</small>
                        </span>
                    </button>

                    <button type="button" class="sv-choice is-rev" :class="{ 'on': mode === 'revision' }"
                            @click="mode = (mode === 'revision') ? null : 'revision'">
                        <span class="sv-choice-ico c-rev">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                        </span>
                        <span>
                            <strong>Minta Perbaikan</strong>
                            <small>Ada data yang perlu diperbaiki</small>
                        </span>
                    </button>

                    <button type="button" class="sv-choice is-no" :class="{ 'on': mode === 'reject' }"
                            @click="mode = (mode === 'reject') ? null : 'reject'">
                        <span class="sv-choice-ico c-no">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <span>
                            <strong>Tolak</strong>
                            <small>Dokumen tidak memenuhi syarat</small>
                        </span>
                    </button>
                </div>

                {{-- Form persetujuan --}}
                <form class="sv-form" x-show="mode === 'approve'" x-cloak x-transition.opacity
                      action="{{ route('admin.seller-verifications.approve', $verification->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <h4>Setujui Pengajuan</h4>
                    <p class="hint">Catatan bersifat opsional dan bisa dilihat sebagai riwayat pemeriksaan.</p>

                    <label for="approval_note" class="sv-sr">Catatan Admin (Opsional)</label>
                    <textarea id="approval_note" name="admin_note" rows="3" maxlength="1000"
                              class="sv-textarea"
                              placeholder="Tuliskan catatan pemeriksaan (opsional)...">{{ old('admin_note') }}</textarea>

                    <button type="submit" class="sv-btn solid-ok"
                            onclick="return confirm('Apakah Anda yakin ingin menyetujui pengajuan ini?')">
                        Setujui Pengajuan
                    </button>
                </form>

                {{-- Form perbaikan --}}
                <form class="sv-form" x-show="mode === 'revision'" x-cloak x-transition.opacity
                      action="{{ route('admin.seller-verifications.revision', $verification->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <h4>Catatan Perbaikan</h4>
                    <p class="hint">Jelaskan dokumen atau informasi yang perlu diperbaiki oleh penjual.</p>

                    <label for="revision_note" class="sv-sr">Catatan Perbaikan</label>
                    <textarea id="revision_note" name="admin_note" rows="3" minlength="5" maxlength="1000" required
                              class="sv-textarea"
                              placeholder="Contoh: Foto identitas kurang jelas, silakan unggah ulang..."></textarea>

                    <button type="submit" class="sv-btn solid-rev"
                            onclick="return confirm('Kirim permintaan perbaikan kepada penjual?')">
                        Kirim Permintaan Perbaikan
                    </button>
                </form>

                {{-- Form penolakan --}}
                <form class="sv-form" x-show="mode === 'reject'" x-cloak x-transition.opacity
                      action="{{ route('admin.seller-verifications.reject', $verification->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <h4>Alasan Penolakan</h4>
                    <p class="hint">Berikan alasan yang jelas agar penjual mengetahui penyebab penolakan.</p>

                    <label for="rejection_note" class="sv-sr">Alasan Penolakan</label>
                    <textarea id="rejection_note" name="admin_note" rows="3" minlength="5" maxlength="1000" required
                              class="sv-textarea"
                              placeholder="Tuliskan alasan penolakan..."></textarea>

                    <button type="submit" class="sv-btn solid-no"
                            onclick="return confirm('Yakin ingin menolak pengajuan ini?')">
                        Kirim Penolakan
                    </button>
                </form>

            </div>
        </div>
    @else
        <div class="sv-panel">
            <div class="sv-done">
                <span class="sv-done-ico">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                </span>
                <div>
                    <h3>Pemeriksaan Selesai</h3>
                    <p>Pengajuan ini sudah diputuskan. Riwayat keputusan tetap tersimpan dan tidak dapat diproses ulang dari halaman ini.</p>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection