@extends('layouts.admin')

@section('title', 'Manajemen Kategori')

@section('content')

@php
    $editingCategory = request()->query('edit')
        ? $categories->firstWhere('id', (int) request()->query('edit'))
        : null;

    $ic = [
        'folder' => 'M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z',
        'ok'     => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'pause'  => 'M14.25 9v6m-4.5 0V9M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'cube'   => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        'plus'   => 'M12 4.5v15m7.5-7.5h-15',
        'pencil' => 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10',
        'trash'  => 'M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0',
        'power'  => 'M5.636 5.636a9 9 0 1012.728 0M12 3v9',
        'search' => 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z',
        'x'      => 'M6 18L18 6M6 6l12 12',
        'alert'  => 'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z',
        'check'  => 'M4.5 12.75l6 6 9-13.5',
    ];
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
.cg {
    --rw: #B84A62; --rw-d: #A03C53; --rw-soft: #FBEFF2; --rw-line: #F1D3DA;
    --ink: #1F2530; --mut: #6B7280; --line: #EDE6E8; --bg: #FAF7F8;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    color: var(--ink); -webkit-font-smoothing: antialiased;
}
.cg, .cg *, .cg *::before, .cg *::after { box-sizing: border-box; }
.cg a { text-decoration: none; color: inherit; }
.cg h1, .cg h2, .cg h3, .cg p, .cg ul { margin: 0; }
.cg ul { padding: 0; list-style: none; }
.cg svg { display: block; }

/* ---------- TOMBOL ---------- */
.cg-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 22px; border: 0; border-radius: 11px; cursor: pointer; font: inherit; font-size: .88rem; font-weight: 700; color: #fff !important; background: var(--rw); transition: background .15s, transform .15s, box-shadow .15s; }
.cg-btn:hover { background: var(--rw-d); transform: translateY(-1px); box-shadow: 0 12px 20px -14px rgba(184,74,98,.95); }
.cg-btn:focus-visible { outline: 3px solid var(--rw-line); outline-offset: 2px; }
.cg-btn svg { width: 18px; height: 18px; }

/* ---------- HEADER ---------- */
.cg-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 24px; }
.cg-head h1 { font-family: 'Lora', Georgia, serif; font-size: clamp(1.5rem, 3vw, 1.95rem); font-weight: 700; letter-spacing: -0.01em; }
.cg-head p { margin-top: 6px; font-size: .9rem; color: var(--mut); }

/* ---------- NOTIFIKASI ---------- */
.cg-alert { position: relative; display: flex; gap: 12px; margin-bottom: 16px; padding: 14px 44px 14px 16px; border-radius: 13px; font-size: .86rem; line-height: 1.6; border: 1px solid; }
.cg-alert-ico { width: 22px; height: 22px; flex-shrink: 0; display: grid; place-items: center; border-radius: 50%; color: #fff; }
.cg-alert-ico svg { width: 12px; height: 12px; }
.cg-alert-ok { color: #15703A; background: #EEF9F2; border-color: #CDEBD8; } .cg-alert-ok .cg-alert-ico { background: #1F9D55; }
.cg-alert-err { color: #A32A30; background: #FEF1F1; border-color: #F6CFD1; } .cg-alert-err .cg-alert-ico { background: #D43F44; }
.cg-alert strong { display: block; font-weight: 700; }
.cg-alert ul { margin-top: 6px; display: grid; gap: 3px; }
.cg-alert ul li::before { content: "• "; }
.cg-alert-x { position: absolute; top: 10px; right: 10px; width: 28px; height: 28px; display: grid; place-items: center; border: 0; border-radius: 8px; cursor: pointer; color: inherit; background: transparent; opacity: .6; transition: all .15s; }
.cg-alert-x:hover { opacity: 1; background: rgba(0,0,0,.05); }
.cg-alert-x svg { width: 16px; height: 16px; }

/* ---------- STATISTIK ---------- */
.cg-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
.cg-stat { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 20px; border: 1px solid var(--line); border-radius: 16px; background: #fff; transition: transform .2s, box-shadow .2s; }
.cg-stat:hover { transform: translateY(-3px); box-shadow: 0 18px 28px -22px rgba(80,40,60,.45); }
.cg-stat small { display: block; font-size: .8rem; font-weight: 600; color: var(--mut); }
.cg-stat strong { display: block; margin-top: 8px; font-family: 'Lora', Georgia, serif; font-size: 1.85rem; font-weight: 700; line-height: 1; }
.cg-stat-ico { width: 48px; height: 48px; flex-shrink: 0; display: grid; place-items: center; border-radius: 14px; color: var(--c); background: var(--b); }
.cg-stat-ico svg { width: 24px; height: 24px; }

/* ---------- KARTU ---------- */
.cg-card { margin-bottom: 24px; border: 1px solid var(--line); border-radius: 18px; background: #fff; overflow: hidden; scroll-margin-top: 90px; }
.cg-card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; padding: 22px 26px; border-bottom: 1px solid var(--line); }
.cg-card-head h2 { font-family: 'Lora', Georgia, serif; font-size: 1.2rem; font-weight: 700; }
.cg-card-head p { margin-top: 4px; font-size: .84rem; color: var(--mut); }
.cg-card-body { padding: 26px; }

/* ---------- FORM ---------- */
.cg-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
.cg-full { grid-column: 1 / -1; }
.cg-field label { display: block; margin-bottom: 8px; font-size: .8rem; font-weight: 700; color: #374151; }
.cg-field label i { font-style: normal; color: var(--rw); }
.cg-input, .cg-select, .cg-textarea { width: 100%; padding: 0 16px; border: 1.5px solid var(--line); border-radius: 12px; outline: 0; font: inherit; font-size: .9rem; color: var(--ink); background: #FCFCFD; transition: border-color .15s, box-shadow .15s, background .15s; }
.cg-input, .cg-select { height: 50px; }
.cg-select { appearance: none; padding-right: 42px; cursor: pointer; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M19.5 8.25l-7.5 7.5-7.5-7.5'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; background-size: 18px; }
.cg-textarea { min-height: 100px; padding: 14px 16px; resize: vertical; line-height: 1.6; }
.cg-input::placeholder, .cg-textarea::placeholder { color: #B0B4BD; }
.cg-input:focus, .cg-select:focus, .cg-textarea:focus { border-color: var(--rw); background: #fff; box-shadow: 0 0 0 4px var(--rw-soft); }

/* saklar aktif */
.cg-switch { display: inline-flex; align-items: center; gap: 12px; cursor: pointer; font-size: .88rem; font-weight: 600; color: #374151; user-select: none; }
.cg-switch input { position: absolute; opacity: 0; pointer-events: none; }
.cg-track { position: relative; width: 44px; height: 26px; flex-shrink: 0; border-radius: 999px; background: #D9D3D6; transition: background .2s; }
.cg-track::after { content: ""; position: absolute; top: 3px; left: 3px; width: 20px; height: 20px; border-radius: 50%; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,.25); transition: transform .2s; }
.cg-switch input:checked + .cg-track { background: var(--rw); }
.cg-switch input:checked + .cg-track::after { transform: translateX(18px); }
.cg-switch input:focus-visible + .cg-track { outline: 3px solid var(--rw-line); outline-offset: 2px; }

.cg-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; margin-top: 22px; padding-top: 22px; border-top: 1px solid var(--line); }

/* ---------- PENCARIAN ---------- */
.cg-search { position: relative; width: 280px; max-width: 100%; }
.cg-search svg { position: absolute; left: 14px; top: 50%; width: 18px; height: 18px; margin-top: -9px; color: #9CA3AF; pointer-events: none; }
.cg-search input { width: 100%; height: 44px; padding: 0 14px 0 42px; border: 1.5px solid var(--line); border-radius: 11px; outline: 0; font: inherit; font-size: .86rem; background: #FCFCFD; transition: all .15s; }
.cg-search input:focus { border-color: var(--rw); background: #fff; box-shadow: 0 0 0 4px var(--rw-soft); }

/* ---------- TABEL ---------- */
.cg-scroll { overflow-x: auto; }
.cg-table { width: 100%; min-width: 880px; border-collapse: collapse; text-align: left; font-size: .88rem; }
.cg-table thead th { padding: 14px 24px; font-size: .7rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; color: #8B8186; background: var(--bg); border-bottom: 1px solid var(--line); white-space: nowrap; }
.cg-table tbody td { padding: 18px 24px; vertical-align: middle; border-bottom: 1px solid #F3EEF0; }
.cg-table tbody tr.cg-row { transition: background .15s; }
.cg-table tbody tr.cg-row:hover { background: #FDF9FA; }
.cg-c { text-align: center; }

.cg-name { display: flex; align-items: center; gap: 14px; }
.cg-name-ico { width: 42px; height: 42px; flex-shrink: 0; display: grid; place-items: center; border-radius: 12px; color: var(--rw); background: var(--rw-soft); }
.cg-name-ico svg { width: 21px; height: 21px; }
.cg-name strong { display: block; font-size: .92rem; font-weight: 700; }
.cg-slug { display: inline-block; margin-top: 4px; padding: 2px 8px; border-radius: 6px; font-size: .7rem; font-weight: 600; color: var(--mut); background: #F4F0F2; }
.cg-desc { max-width: 320px; margin-top: 6px; font-size: .78rem; line-height: 1.6; color: var(--mut); }

.cg-parent { display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: .78rem; font-weight: 600; color: var(--rw-d); background: var(--rw-soft); border: 1px solid var(--rw-line); }
.cg-parent-main { color: var(--mut); background: #F4F0F2; border-color: transparent; }
.cg-count { display: inline-block; min-width: 38px; padding: 5px 12px; border-radius: 999px; font-size: .82rem; font-weight: 800; background: #F4F0F2; }

.cg-pill { display: inline-flex; align-items: center; gap: 7px; padding: 6px 13px; border-radius: 999px; font-size: .76rem; font-weight: 700; }
.cg-pill::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
.cg-pill-on { color: #15703A; background: #E3F6EA; } .cg-pill-off { color: #6B7280; background: #EEEBED; }

.cg-ops { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 8px; }
.cg-ops form { margin: 0; }
.cg-op { display: inline-flex; align-items: center; gap: 6px; padding: 8px 13px; border: 0; border-radius: 9px; cursor: pointer; font: inherit; font-size: .76rem; font-weight: 700; transition: all .15s; white-space: nowrap; }
.cg-op svg { width: 15px; height: 15px; }
.cg-op-edit { color: var(--rw-d); background: var(--rw-soft); } .cg-op-edit:hover { color: #fff; background: var(--rw); }
.cg-op-tog { color: #92400E; background: #FEF3C7; } .cg-op-tog:hover { color: #fff; background: #D97706; }
.cg-op-del { color: #B3282E; background: #FDECEC; } .cg-op-del:hover { color: #fff; background: #D43F44; }

/* panel edit */
.cg-edit td { padding: 0 !important; background: var(--rw-soft); border-bottom: 1px solid var(--rw-line) !important; }
.cg-edit-in { padding: 26px; scroll-margin-top: 90px; }
.cg-edit-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px; }
.cg-edit-head h3 { font-family: 'Lora', Georgia, serif; font-size: 1.1rem; font-weight: 700; }
.cg-edit-close { display: inline-flex; align-items: center; gap: 6px; padding: 7px 12px; border-radius: 9px; font-size: .8rem; font-weight: 700; color: var(--mut); background: #fff; border: 1px solid var(--rw-line); transition: all .15s; }
.cg-edit-close:hover { color: var(--rw-d); }
.cg-edit-close svg { width: 15px; height: 15px; }
.cg-edit .cg-input, .cg-edit .cg-select, .cg-edit .cg-textarea { background: #fff; }

/* kosong */
.cg-empty td { padding: 60px 24px !important; text-align: center; }
.cg-empty-ico { width: 64px; height: 64px; display: grid; place-items: center; margin: 0 auto; border-radius: 20px; color: var(--rw); background: var(--rw-soft); }
.cg-empty-ico svg { width: 30px; height: 30px; }
.cg-empty strong { display: block; margin-top: 16px; font-size: 1rem; }
.cg-empty p { margin-top: 6px; font-size: .86rem; color: var(--mut); }
#cgNoResult { display: none; }

.cg-foot { padding: 16px 24px; border-top: 1px solid var(--line); }
.cg-foot:empty { display: none; }

/* ---------- RESPONSIF ---------- */
@@media (max-width: 1100px) { .cg-stats { grid-template-columns: repeat(2, 1fr); } }
@@media (max-width: 720px) {
    .cg-grid { grid-template-columns: 1fr; }
    .cg-card-body { padding: 20px 18px; }
    .cg-card-head { padding: 18px; }
    .cg-search { width: 100%; }
    .cg-edit-in { padding: 20px 18px; }
    .cg-head .cg-btn { width: 100%; }
}
@@media (max-width: 480px) {
    .cg-stats { grid-template-columns: 1fr; gap: 12px; }
}
@@media (prefers-reduced-motion: reduce) { .cg-stat, .cg-btn { transition: none; } }
</style>

<div class="cg">

    {{-- ================= HEADER ================= --}}
    <div class="cg-head">
        <div>
            <h1>Manajemen Kategori</h1>
            <p>Kelola kategori dan subkategori produk TRUSTMARKET.</p>
        </div>

        <a href="#form-tambah-kategori" class="cg-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['plus'] }}"/></svg>
            Tambah Kategori
        </a>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    @if(session('success'))
        <div class="cg-alert cg-alert-ok" role="status">
            <span class="cg-alert-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['check'] }}"/></svg></span>
            <div>{{ session('success') }}</div>
            <button type="button" class="cg-alert-x" onclick="this.parentElement.remove()" aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['x'] }}"/></svg></button>
        </div>
    @endif

    @if(session('error'))
        <div class="cg-alert cg-alert-err" role="alert">
            <span class="cg-alert-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 7v6m0 4h.01"/></svg></span>
            <div>{{ session('error') }}</div>
            <button type="button" class="cg-alert-x" onclick="this.parentElement.remove()" aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['x'] }}"/></svg></button>
        </div>
    @endif

    @if($errors->any())
        <div class="cg-alert cg-alert-err" role="alert">
            <span class="cg-alert-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 7v6m0 4h.01"/></svg></span>
            <div>
                <strong>Periksa kembali data kategori:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="cg-alert-x" onclick="this.parentElement.remove()" aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['x'] }}"/></svg></button>
        </div>
    @endif

    {{-- ================= STATISTIK ================= --}}
    <div class="cg-stats">
        <div class="cg-stat">
            <div>
                <small>Total Kategori</small>
                <strong>{{ number_format($stats['total']) }}</strong>
            </div>
            <span class="cg-stat-ico" style="--c:#B84A62;--b:#FBEFF2"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['folder'] }}"/></svg></span>
        </div>

        <div class="cg-stat">
            <div>
                <small>Kategori Aktif</small>
                <strong>{{ number_format($stats['active']) }}</strong>
            </div>
            <span class="cg-stat-ico" style="--c:#15803D;--b:#E3F6EA"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['ok'] }}"/></svg></span>
        </div>

        <div class="cg-stat">
            <div>
                <small>Kategori Nonaktif</small>
                <strong>{{ number_format($stats['inactive']) }}</strong>
            </div>
            <span class="cg-stat-ico" style="--c:#B45309;--b:#FEF3C7"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['pause'] }}"/></svg></span>
        </div>

        <div class="cg-stat">
            <div>
                <small>Total Produk</small>
                <strong>{{ number_format($stats['products']) }}</strong>
            </div>
            <span class="cg-stat-ico" style="--c:#6D4FD1;--b:#F0ECFB"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['cube'] }}"/></svg></span>
        </div>
    </div>

    {{-- ================= FORM TAMBAH ================= --}}
    <div id="form-tambah-kategori" class="cg-card">
        <div class="cg-card-head">
            <div>
                <h2>Tambah Kategori Baru</h2>
                <p>Masukkan informasi kategori yang ingin ditambahkan.</p>
            </div>
        </div>

        <div class="cg-card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="cg-grid">
                    <div class="cg-field">
                        <label for="add_name">Nama Kategori <i>*</i></label>
                        <input id="add_name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Elektronik" required class="cg-input">
                    </div>

                    <div class="cg-field">
                        <label for="add_parent">Kategori Induk</label>
                        <select id="add_parent" name="parent_id" class="cg-select">
                            <option value="">Kategori Utama</option>
                            @foreach($parentCategories as $parent)
                                <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="cg-field cg-full">
                        <label for="add_desc">Deskripsi</label>
                        <textarea id="add_desc" name="description" rows="3" placeholder="Tuliskan deskripsi kategori..." class="cg-textarea">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="cg-actions">
                    <label class="cg-switch">
                        <input type="checkbox" name="is_active" value="1" checked>
                        <span class="cg-track"></span>
                        Aktifkan kategori
                    </label>

                    <button type="submit" class="cg-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['check'] }}"/></svg>
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= DAFTAR KATEGORI ================= --}}
    <div class="cg-card">
        <div class="cg-card-head">
            <div>
                <h2>Daftar Kategori</h2>
                <p>Seluruh kategori yang terdaftar di TRUSTMARKET.</p>
            </div>

            <label class="cg-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['search'] }}"/></svg>
                <input type="text" id="cgSearch" placeholder="Cari di halaman ini..." autocomplete="off">
            </label>
        </div>

        <div class="cg-scroll">
            <table class="cg-table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Kategori Induk</th>
                        <th class="cg-c">Produk</th>
                        <th class="cg-c">Subkategori</th>
                        <th class="cg-c">Status</th>
                        <th class="cg-c">Aksi</th>
                    </tr>
                </thead>

                <tbody id="cgBody">
                    @forelse($categories as $category)

                        <tr class="cg-row" data-name="{{ strtolower($category->name.' '.$category->slug) }}">
                            <td>
                                <div class="cg-name">
                                    <span class="cg-name-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['folder'] }}"/></svg></span>
                                    <div>
                                        <strong>{{ $category->name }}</strong>
                                        <span class="cg-slug">{{ $category->slug }}</span>
                                        @if($category->description)
                                            <div class="cg-desc">{{ $category->description }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td>
                                @if($category->parent)
                                    <span class="cg-parent">{{ $category->parent->name }}</span>
                                @else
                                    <span class="cg-parent cg-parent-main">Kategori Utama</span>
                                @endif
                            </td>

                            <td class="cg-c"><span class="cg-count">{{ $category->products_count }}</span></td>
                            <td class="cg-c"><span class="cg-count">{{ $category->children_count }}</span></td>

                            <td class="cg-c">
                                @if($category->is_active)
                                    <span class="cg-pill cg-pill-on">Aktif</span>
                                @else
                                    <span class="cg-pill cg-pill-off">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="cg-ops">
                                    <a href="{{ route('admin.categories.index', ['edit' => $category->id]) }}" class="cg-op cg-op-edit">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['pencil'] }}"/></svg>
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.categories.toggle', $category) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="cg-op cg-op-tog">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['power'] }}"/></svg>
                                            {{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cg-op cg-op-del">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['trash'] }}"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        @if($editingCategory && $editingCategory->id === $category->id)
                            <tr class="cg-edit">
                                <td colspan="6">
                                    <div class="cg-edit-in" id="cgEditPanel">

                                        <div class="cg-edit-head">
                                            <h3>Edit Kategori: {{ $category->name }}</h3>
                                            <a href="{{ route('admin.categories.index') }}" class="cg-edit-close">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['x'] }}"/></svg>
                                                Tutup
                                            </a>
                                        </div>

                                        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <div class="cg-grid">
                                                <div class="cg-field">
                                                    <label for="edit_name">Nama Kategori</label>
                                                    <input id="edit_name" type="text" name="name" value="{{ old('name', $category->name) }}" required class="cg-input">
                                                </div>

                                                <div class="cg-field">
                                                    <label for="edit_parent">Kategori Induk</label>
                                                    <select id="edit_parent" name="parent_id" class="cg-select">
                                                        <option value="">Kategori Utama</option>
                                                        @foreach($parentCategories as $parent)
                                                            @if($parent->id !== $category->id)
                                                                <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                                                                    {{ $parent->name }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="cg-field cg-full">
                                                    <label for="edit_desc">Deskripsi</label>
                                                    <textarea id="edit_desc" name="description" rows="3" class="cg-textarea">{{ old('description', $category->description) }}</textarea>
                                                </div>
                                            </div>

                                            <div class="cg-actions" style="border-top-color: var(--rw-line)">
                                                <label class="cg-switch">
                                                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                                                    <span class="cg-track"></span>
                                                    Kategori aktif
                                                </label>

                                                <button type="submit" class="cg-btn">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['check'] }}"/></svg>
                                                    Simpan Perubahan
                                                </button>
                                            </div>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endif

                    @empty

                        <tr class="cg-empty">
                            <td colspan="6">
                                <div class="cg-empty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['folder'] }}"/></svg></div>
                                <strong>Belum ada kategori</strong>
                                <p>Tambahkan kategori pertama melalui formulir di atas.</p>
                            </td>
                        </tr>

                    @endforelse

                    <tr class="cg-empty" id="cgNoResult">
                        <td colspan="6">
                            <div class="cg-empty-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['search'] }}"/></svg></div>
                            <strong>Kategori tidak ditemukan</strong>
                            <p>Coba kata kunci lain.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="cg-foot">{{ $categories->links() }}</div>
    </div>

</div>

<script>
(function () {
    /* Cari cepat di halaman yang sedang tampil */
    var input = document.getElementById('cgSearch');
    var body  = document.getElementById('cgBody');
    var none  = document.getElementById('cgNoResult');
    if (input && body) {
        var rows = body.querySelectorAll('tr.cg-row');
        input.addEventListener('input', function () {
            var q = input.value.trim().toLowerCase();
            var shown = 0;
            rows.forEach(function (row) {
                var ok = !q || row.getAttribute('data-name').indexOf(q) !== -1;
                row.style.display = ok ? '' : 'none';
                var next = row.nextElementSibling;
                if (next && next.classList.contains('cg-edit')) next.style.display = ok ? '' : 'none';
                if (ok) shown++;
            });
            none.style.display = (rows.length && shown === 0) ? 'table-row' : 'none';
        });
    }

    /* Gulung ke panel edit saat dibuka */
    var panel = document.getElementById('cgEditPanel');
    if (panel) panel.scrollIntoView({ behavior: 'smooth', block: 'center' });
})();
</script>

@endsection