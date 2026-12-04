
@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Kelola akun Admin, Penjual, dan Pembeli di TrustMarket')

@section('content')
<style>
/* ==========================================================================
   MANAJEMEN PENGGUNA - HALAMAN INDEX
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

.um-sr {
    position: absolute;
    width: 1px;
    height: 1px;
    margin: -1px;
    padding: 0;
    overflow: hidden;
    clip: rect(0,0,0,0);
    border: 0;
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

/* Panel */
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

/* Filter pencarian */
.um-toolbar {
    display: grid;
    gap: 10px;
    grid-template-columns: minmax(0, 1fr) 170px 170px auto;
    padding: 0 20px 18px;
}

.um-field {
    position: relative;
}

.um-field .lead {
    position: absolute;
    left: 13px;
    top: 50%;
    width: 18px;
    height: 18px;
    transform: translateY(-50%);
    color: var(--um-faint);
    pointer-events: none;
}

.um-input, .um-select {
    width: 100%;
    height: 42px;
    padding: 0 14px;
    border: 1px solid #e9dfe2;
    border-radius: 10px;
    background-color: #fff;
    font: inherit;
    font-size: .875rem;
    font-weight: 500;
    color: var(--um-ink);
    outline: none;
    transition: border-color .15s ease, box-shadow .15s ease;
}

.um-input.has-ico {
    padding-left: 40px;
}

.um-input::placeholder {
    color: #a39ba0;
}

.um-select {
    appearance: none;
    -webkit-appearance: none;
    padding-right: 38px;
    cursor: pointer;
    background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><path d='M19.5 8.25l-7.5 7.5-7.5-7.5'/></svg>");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px;
}

.um-input:focus, .um-select:focus {
    border-color: var(--um-rose);
    box-shadow: 0 0 0 3px rgba(217, 38, 56, .12);
}

.um-toolbar-actions {
    display: flex;
    gap: 8px;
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

.um .um-btn.um-btn.is-primary {
    background: var(--um-rose) !important;
    color: #fff !important;
    border-color: var(--um-rose) !important;
}

.um .um-btn.um-btn.is-primary:hover {
    background: var(--um-rose-d) !important;
    color: #fff !important;
    border-color: var(--um-rose-d) !important;
}

.um .um-btn.um-btn.is-danger {
    color: #b42318 !important;
    border-color: #fecdca !important;
}

.um .um-btn.um-btn.is-danger:hover {
    background: #fef3f2 !important;
    color: #b42318 !important;
}

.um .um-btn.um-btn.is-success {
    color: #067647 !important;
    border-color: #abefc6 !important;
}

.um .um-btn.um-btn.is-success:hover {
    background: #ecfdf3 !important;
    color: #067647 !important;
}

.um .um-btn.um-btn.is-sm {
    height: 34px;
    padding: 0 13px;
    font-size: .78rem;
    border-radius: 8px !important;
}

/* Tabel pengguna */
.um-tablewrap {
    overflow-x: auto;
    border-top: 1px solid var(--um-line);
}

.um-table {
    width: 100%;
    min-width: 880px;
    border-collapse: collapse;
    text-align: left;
    font-size: .875rem;
}

.um-table th {
    padding: 12px 20px;
    background: #fcf8f9;
    font-size: .68rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: #8b8186;
    white-space: nowrap;
}

.um-table td {
    padding: 14px 20px;
    vertical-align: middle;
    border-top: 1px solid #f6eef0;
}

.um-table tbody tr:first-child td {
    border-top: 0;
}

.um-table tbody tr {
    transition: background-color .15s ease;
}

.um-table tbody tr:hover {
    background: #fffafb;
}

.um-table .r {
    text-align: right;
}

/* Identitas pengguna */
.um-user {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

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

.um-name {
    font-weight: 700;
    line-height: 1.3;
    color: var(--um-ink);
}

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

/* Aksi tabel */
.um-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
}

.um-actions form {
    margin: 0;
}

/* Data kosong */
.um-empty {
    padding: 56px 20px;
    text-align: center;
}

.um-empty-ico {
    width: 56px;
    height: 56px;
    margin: 0 auto 14px;
    display: grid;
    place-items: center;
    border-radius: 16px;
    background: var(--um-soft);
    color: var(--um-rose);
}

.um-empty-ico svg {
    width: 26px;
    height: 26px;
}

.um-empty strong {
    display: block;
    font-size: .95rem;
    font-weight: 700;
}

.um-empty p {
    margin-top: 4px;
    font-size: .84rem;
    color: var(--um-mut);
}

/* Pagination */
.um-pager {
    padding: 14px 20px;
    border-top: 1px solid var(--um-line);
}

/* Responsif */
@@media (max-width: 1100px) {
    .um-kpis {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@@media (max-width: 900px) {
    .um-toolbar {
        grid-template-columns: 1fr 1fr;
    }

    .um-toolbar .um-field.search,
    .um-toolbar .um-toolbar-actions {
        grid-column: 1 / -1;
    }
}

@@media (max-width: 640px) {
    .um-kpis {
        grid-template-columns: minmax(0, 1fr);
    }

    .um-panel-head,
    .um-toolbar {
        padding-left: 16px;
        padding-right: 16px;
    }
}
</style>

@php
    $hasFilter = filled($filters['q'] ?? null) || filled($filters['role'] ?? null) || filled($filters['active'] ?? null);

    $kpis = [
        ['label' => 'Total Pengguna', 'value' => $stats['total'],   'tone' => 't-rose',
         'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
        ['label' => 'Akun Aktif',     'value' => $stats['active'],  'tone' => 't-green',
         'icon' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label' => 'Penjual',        'value' => $stats['sellers'], 'tone' => 't-blue',
         'icon' => 'M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z'],
        ['label' => 'Pembeli',        'value' => $stats['buyers'],  'tone' => 't-amber',
         'icon' => 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z'],
    ];
@endphp

<div class="um">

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
    <div class="um-kpis">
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

    {{-- Daftar pengguna: filter + tabel dalam satu panel --}}
    <div class="um-panel">

        <div class="um-panel-head">
            <div>
                <h3>Daftar Pengguna</h3>
                <p>
                    Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                    dari {{ number_format($users->total()) }} pengguna
                </p>
            </div>
        </div>

        <form action="{{ route('admin.users.index') }}" method="GET">
            <div class="um-toolbar">

                <div class="um-field search">
                    <label for="q" class="um-sr">Pencarian</label>
                    <svg class="lead" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}"
                           placeholder="Cari nama atau email pengguna..."
                           class="um-input has-ico" autocomplete="off">
                </div>

                <div>
                    <label for="role" class="um-sr">Peran Pengguna</label>
                    <select id="role" name="role" class="um-select" onchange="this.form.submit()">
                        <option value="">Semua Peran</option>
                        <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>Admin</option>
                        <option value="seller" @selected(($filters['role'] ?? '') === 'seller')>Penjual</option>
                        <option value="buyer" @selected(($filters['role'] ?? '') === 'buyer')>Pembeli</option>
                    </select>
                </div>

                <div>
                    <label for="active" class="um-sr">Status Akun</label>
                    <select id="active" name="active" class="um-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="1" @selected(($filters['active'] ?? '') === '1')>Aktif</option>
                        <option value="0" @selected(($filters['active'] ?? '') === '0')>Nonaktif</option>
                    </select>
                </div>

                <div class="um-toolbar-actions">
                    <button type="submit" class="um-btn is-primary">Cari</button>
                    @if($hasFilter)
                        <a href="{{ route('admin.users.index') }}" class="um-btn">Reset</a>
                    @endif
                </div>

            </div>
        </form>

        <div class="um-tablewrap">
            <table class="um-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Telepon</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Bergabung</th>
                        <th class="r">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $item)
                        <tr>
                            <td>
                                <div class="um-user">
                                    <div class="um-ava">{{ mb_strtoupper(mb_substr($item->name, 0, 1)) }}</div>
                                    <div>
                                        <p class="um-name">{{ $item->name }}</p>
                                        <p class="um-sub">{{ $item->email }}</p>
                                    </div>
                                </div>
                            </td>

                            <td>
                                @if($item->phone)
                                    <span>{{ $item->phone }}</span>
                                @else
                                    <span class="um-faint">Belum diisi</span>
                                @endif
                            </td>

                            <td>
                                @if($item->role === 'admin')
                                    <span class="um-pill p-admin">Admin</span>
                                @elseif($item->role === 'seller')
                                    <span class="um-pill p-seller">Penjual</span>
                                @else
                                    <span class="um-pill p-buyer">Pembeli</span>
                                @endif
                            </td>

                            <td>
                                @if($item->is_active)
                                    <span class="um-pill p-on"><i></i>Aktif</span>
                                @else
                                    <span class="um-pill p-off"><i></i>Nonaktif</span>
                                @endif
                            </td>

                            <td class="um-muted">
                                {{ $item->created_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                            </td>

                            <td>
                                <div class="um-actions">
                                    <a href="{{ route('admin.users.show', $item->id) }}" class="um-btn is-sm">Detail</a>

                                    @if($item->role !== 'admin' && $item->id !== auth()->id())
                                        @if($item->is_active)
                                            <form action="{{ route('admin.users.deactivate', $item->id) }}" method="POST"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menonaktifkan akun ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="um-btn is-sm is-danger">Nonaktifkan</button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.users.activate', $item->id) }}" method="POST"
                                                  onsubmit="return confirm('Aktifkan kembali akun pengguna ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="um-btn is-sm is-success">Aktifkan</button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="um-empty">
                                    <div class="um-empty-ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                                    </div>
                                    <strong>Pengguna tidak ditemukan</strong>
                                    <p>Coba ubah kata kunci atau filter pencarian.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="um-pager">
                {{ $users->withQueryString()->links() }}
            </div>
        @endif
    </div>

</div>
@endsection