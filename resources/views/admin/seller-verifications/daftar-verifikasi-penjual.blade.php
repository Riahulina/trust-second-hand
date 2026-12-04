@extends('layouts.admin')

@section('title', 'Verifikasi Penjual')
@section('page_title', 'Verifikasi Penjual')
@section('page_subtitle', 'Periksa identitas dan dokumen penjual sebelum memberi persetujuan')

@section('content')
<style>
/* ==========================================================================
   VERIFIKASI PENJUAL - INDEX
   Nama class sengaja tidak memakai kata "card", "stat", atau "box" supaya
   tidak kena aturan global layout (penyebab border bertumpuk).
   ========================================================================== */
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
.sv h1, .sv h2, .sv h3, .sv p { margin: 0; }

@keyframes sv-rise { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
.sv > * { animation: sv-rise .4s ease both; }
.sv > *:nth-child(2) { animation-delay: .04s; }
.sv > *:nth-child(3) { animation-delay: .08s; }
.sv > *:nth-child(4) { animation-delay: .12s; }
@@media (prefers-reduced-motion: reduce) { .sv > * { animation: none; } }

.sv-sr { position: absolute; width: 1px; height: 1px; margin: -1px; padding: 0; overflow: hidden; clip: rect(0,0,0,0); border: 0; }

/* ---------- ALERT ---------- */
.sv-alert { display: flex; align-items: flex-start; gap: 10px; padding: 12px 16px; border-radius: 12px; font-size: .85rem; font-weight: 600; line-height: 1.5; }
.sv-alert svg { width: 18px; height: 18px; margin-top: 2px; }
.sv-alert.ok  { background: #ecfdf3; color: #067647; }
.sv-alert.err { background: #fef3f2; color: #b42318; }
.sv-alert ul { margin: 4px 0 0; padding-left: 18px; font-weight: 500; }

/* ---------- RINGKASAN ---------- */
.sv-kpis { display: grid; gap: 16px; grid-template-columns: repeat(5, minmax(0, 1fr)); }
.sv-kpi { display: flex; align-items: center; gap: 14px; padding: 18px; background: #fff; border: 1px solid var(--sv-line); border-radius: 16px; }
.sv-kpi-ico { width: 44px; height: 44px; flex-shrink: 0; display: grid; place-items: center; border-radius: 12px; }
.sv-kpi-ico svg { width: 22px; height: 22px; }
.sv-kpi-txt { min-width: 0; }
.sv-kpi-txt span { display: block; font-size: .78rem; font-weight: 600; line-height: 1.3; color: var(--sv-mut); white-space: nowrap; }
.sv-kpi-txt strong { display: block; margin-top: 3px; font-family: 'Sora', sans-serif; font-size: 1.5rem; font-weight: 700; line-height: 1.15; letter-spacing: -0.02em; }
.t-rose  { background: #fff1f2; color: #d92638; }
.t-amber { background: #fffaeb; color: #b54708; }
.t-green { background: #ecfdf3; color: #067647; }
.t-red   { background: #fef3f2; color: #b42318; }
.t-blue  { background: #eff8ff; color: #175cd3; }

/* ---------- PANEL ---------- */
.sv-panel { background: #fff; border: 1px solid var(--sv-line); border-radius: 16px; overflow: hidden; }
.sv-panel-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 18px 20px; }
.sv-panel-head h3 { font-family: 'Sora', sans-serif; font-size: 1rem; font-weight: 700; letter-spacing: -0.01em; }
.sv-panel-head p { margin-top: 3px; font-size: .8rem; font-weight: 500; color: var(--sv-mut); }

/* ---------- FILTER ---------- */
.sv-toolbar { display: grid; gap: 10px; grid-template-columns: minmax(0, 1fr) 190px auto; padding: 0 20px 18px; }
.sv-field { position: relative; }
.sv-field .lead { position: absolute; left: 13px; top: 50%; width: 18px; height: 18px; transform: translateY(-50%); color: var(--sv-faint); pointer-events: none; }
.sv-input, .sv-select {
    width: 100%; height: 42px; padding: 0 14px; border: 1px solid #e9dfe2; border-radius: 10px;
    background-color: #fff; font: inherit; font-size: .875rem; font-weight: 500; color: var(--sv-ink); outline: none;
    transition: border-color .15s ease, box-shadow .15s ease;
}
.sv-input.has-ico { padding-left: 40px; }
.sv-input::placeholder { color: #a39ba0; }
.sv-select {
    appearance: none; -webkit-appearance: none; padding-right: 38px; cursor: pointer;
    background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><path d='M19.5 8.25l-7.5 7.5-7.5-7.5'/></svg>");
    background-repeat: no-repeat; background-position: right 12px center; background-size: 16px;
}
.sv-input:focus, .sv-select:focus { border-color: var(--sv-rose); box-shadow: 0 0 0 3px rgba(217, 38, 56, .12); }
.sv-toolbar-actions { display: flex; gap: 8px; }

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
.sv .sv-btn.sv-btn.is-primary { background: var(--sv-rose) !important; color: #fff !important; border-color: var(--sv-rose) !important; }
.sv .sv-btn.sv-btn.is-primary:hover { background: var(--sv-rose-d) !important; color: #fff !important; border-color: var(--sv-rose-d) !important; }
.sv .sv-btn.sv-btn.is-sm { height: 34px; padding: 0 14px; font-size: .78rem; border-radius: 8px !important; }

/* ---------- TABEL ---------- */
.sv-tablewrap { overflow-x: auto; border-top: 1px solid var(--sv-line); }
.sv-table { width: 100%; min-width: 960px; border-collapse: collapse; text-align: left; font-size: .875rem; }
.sv-table th { padding: 12px 20px; background: #fcf8f9; font-size: .68rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #8b8186; white-space: nowrap; }
.sv-table td { padding: 14px 20px; vertical-align: middle; border-top: 1px solid #f6eef0; }
.sv-table tbody tr:first-child td { border-top: 0; }
.sv-table tbody tr { transition: background-color .15s ease; }
.sv-table tbody tr:hover { background: #fffafb; }
.sv-table .r { text-align: right; }

.sv-user { display: flex; align-items: center; gap: 12px; min-width: 0; }
.sv-ava { width: 40px; height: 40px; flex-shrink: 0; display: grid; place-items: center; border-radius: 10px; background: var(--sv-soft); color: var(--sv-rose-d); font-family: 'Sora', sans-serif; font-size: .9rem; font-weight: 700; }
.sv-name { font-weight: 700; line-height: 1.3; }
.sv-sub { margin-top: 2px; font-size: .78rem; font-weight: 500; line-height: 1.3; color: var(--sv-mut); word-break: break-all; }
.sv-muted { color: var(--sv-mut); }
.sv-faint { color: var(--sv-faint); }

.sv-pill { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 999px; font-size: .74rem; font-weight: 700; line-height: 1; white-space: nowrap; }
.sv-pill i { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
.p-wait { background: #fffaeb; color: #b54708; }
.p-ok   { background: #ecfdf3; color: #067647; }
.p-no   { background: #fef3f2; color: #b42318; }
.p-rev  { background: #eff8ff; color: #175cd3; }

.sv-actions { display: flex; justify-content: flex-end; }

.sv-empty { padding: 56px 20px; text-align: center; }
.sv-empty-ico { width: 56px; height: 56px; margin: 0 auto 14px; display: grid; place-items: center; border-radius: 16px; background: var(--sv-soft); color: var(--sv-rose); }
.sv-empty-ico svg { width: 26px; height: 26px; }
.sv-empty strong { display: block; font-size: .95rem; font-weight: 700; }
.sv-empty p { margin-top: 4px; font-size: .84rem; color: var(--sv-mut); }

.sv-pager { padding: 14px 20px; border-top: 1px solid var(--sv-line); }

/* ---------- RESPONSIF ---------- */
@@media (max-width: 1280px) { .sv-kpis { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@@media (max-width: 900px) {
    .sv-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .sv-toolbar { grid-template-columns: 1fr; }
}
@@media (max-width: 560px) {
    .sv-kpis { grid-template-columns: minmax(0, 1fr); }
    .sv-panel-head, .sv-toolbar { padding-left: 16px; padding-right: 16px; }
}
</style>

@php
    $hasFilter = filled($filters['q'] ?? null) || filled($filters['status'] ?? null);

    $kpis = [
        ['label' => 'Total Pengajuan',  'value' => $stats['total'],    'tone' => 't-rose',
         'icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
        ['label' => 'Menunggu',         'value' => $stats['pending'],  'tone' => 't-amber',
         'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label' => 'Disetujui',        'value' => $stats['approved'], 'tone' => 't-green',
         'icon' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label' => 'Ditolak',          'value' => $stats['rejected'], 'tone' => 't-red',
         'icon' => 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label' => 'Perlu Perbaikan',  'value' => $stats['revision'], 'tone' => 't-blue',
         'icon' => 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10'],
    ];

    $statusMap = [
        'pending'  => ['Menunggu', 'p-wait'],
        'approved' => ['Disetujui', 'p-ok'],
        'rejected' => ['Ditolak', 'p-no'],
    ];
@endphp

<div class="sv">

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
                <p>Terjadi kesalahan:</p>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="sv-kpis">
        @foreach($kpis as $kpi)
            <div class="sv-kpi">
                <span class="sv-kpi-ico {{ $kpi['tone'] }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $kpi['icon'] }}"/></svg>
                </span>
                <div class="sv-kpi-txt">
                    <span>{{ $kpi['label'] }}</span>
                    <strong>{{ number_format($kpi['value']) }}</strong>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Daftar pengajuan: filter + tabel dalam satu panel --}}
    <div class="sv-panel">

        <div class="sv-panel-head">
            <div>
                <h3>Daftar Pengajuan Penjual</h3>
                <p>
                    Menampilkan {{ $verifications->firstItem() ?? 0 }}–{{ $verifications->lastItem() ?? 0 }}
                    dari {{ number_format($verifications->total()) }} pengajuan
                </p>
            </div>
        </div>

        <form action="{{ route('admin.seller-verifications.index') }}" method="GET">
            <div class="sv-toolbar">

                <div class="sv-field">
                    <label for="q" class="sv-sr">Cari Pengajuan</label>
                    <svg class="lead" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}"
                           placeholder="Nama, email, toko, atau nomor identitas..."
                           class="sv-input has-ico" autocomplete="off">
                </div>

                <div>
                    <label for="status" class="sv-sr">Status Pengajuan</label>
                    <select id="status" name="status" class="sv-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Menunggu</option>
                        <option value="approved" @selected(($filters['status'] ?? '') === 'approved')>Disetujui</option>
                        <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Ditolak</option>
                        <option value="revision" @selected(($filters['status'] ?? '') === 'revision')>Perlu Perbaikan</option>
                    </select>
                </div>

                <div class="sv-toolbar-actions">
                    <button type="submit" class="sv-btn is-primary">Cari</button>
                    @if($hasFilter)
                        <a href="{{ route('admin.seller-verifications.index') }}" class="sv-btn">Reset</a>
                    @endif
                </div>

            </div>
        </form>

        <div class="sv-tablewrap">
            <table class="sv-table">
                <thead>
                    <tr>
                        <th>Penjual</th>
                        <th>Toko</th>
                        <th>Nama Identitas</th>
                        <th>Diajukan</th>
                        <th>Status</th>
                        <th class="r">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($verifications as $verification)
                        @php
                            $seller  = $verification->sellerProfile;
                            $account = $seller?->user;
                            [$statusLabel, $statusClass] = $statusMap[$verification->status] ?? ['Perlu Perbaikan', 'p-rev'];
                        @endphp

                        <tr>
                            <td>
                                <div class="sv-user">
                                    <div class="sv-ava">{{ mb_strtoupper(mb_substr($account?->name ?? '?', 0, 1)) }}</div>
                                    <div>
                                        <p class="sv-name">{{ $account?->name ?? 'Pengguna tidak ditemukan' }}</p>
                                        <p class="sv-sub">{{ $account?->email ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <p class="sv-name">{{ $seller?->store_name ?? 'Nama toko belum tersedia' }}</p>
                                <p class="sv-sub">{{ $seller?->city ?? 'Kota belum diisi' }}</p>
                            </td>

                            <td>
                                <p class="sv-name">{{ $verification->full_name }}</p>
                                <p class="sv-sub">Pengajuan #{{ $verification->id }}</p>
                            </td>

                            <td class="sv-muted">
                                {{ $verification->submitted_at?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}
                            </td>

                            <td>
                                <span class="sv-pill {{ $statusClass }}"><i></i>{{ $statusLabel }}</span>
                            </td>

                            <td>
                                <div class="sv-actions">
                                    <a href="{{ route('admin.seller-verifications.show', $verification->id) }}"
                                       class="sv-btn is-sm {{ $verification->status === 'pending' ? 'is-primary' : '' }}">
                                        {{ $verification->status === 'pending' ? 'Tinjau' : 'Lihat Detail' }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="sv-empty">
                                    <div class="sv-empty-ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                    </div>
                                    <strong>{{ $hasFilter ? 'Pengajuan tidak ditemukan' : 'Belum ada pengajuan verifikasi' }}</strong>
                                    <p>{{ $hasFilter ? 'Coba ubah kata kunci atau filter pencarian.' : 'Pengajuan dari penjual akan muncul di halaman ini.' }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($verifications->hasPages())
            <div class="sv-pager">
                {{ $verifications->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>
@endsection