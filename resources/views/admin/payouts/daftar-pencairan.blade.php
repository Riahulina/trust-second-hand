@extends('layouts.admin')

@section('title', 'Pencairan Dana')

@section('content')
@php
    $statusLabels = [
        'pending' => 'Menunggu',
        'processing' => 'Sedang Diproses',
        'paid' => 'Sudah Dibayar',
        'failed' => 'Gagal',
    ];

    $statusClasses = [
        'pending' => 'payout-status-pending',
        'processing' => 'payout-status-processing',
        'paid' => 'payout-status-paid',
        'failed' => 'payout-status-failed',
    ];
@endphp

<style>
    .payout-page {
        color: #292524;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .payout-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 24px;
    }

    .payout-heading h1 {
        margin: 0 0 7px;
        font-family: 'Lora', serif;
        font-size: 27px;
        font-weight: 700;
        color: #292524;
    }

    .payout-heading p {
        margin: 0;
        color: #78716c;
        font-size: 13px;
    }

    .payout-info {
        padding: 16px 18px;
        margin-bottom: 22px;
        border: 1px solid #f5d6df;
        border-radius: 13px;
        background: #fff7f9;
        color: #881337;
        font-size: 13px;
        line-height: 1.7;
    }

    .payout-alert {
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 10px;
        font-size: 13px;
    }

    .payout-alert-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }

    .payout-alert-error {
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #9f1239;
    }

    .payout-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .payout-stat {
        padding: 17px;
        border: 1px solid #eee7e7;
        border-radius: 13px;
        background: #fff;
    }

    .payout-stat-label {
        color: #78716c;
        font-size: 12px;
        margin-bottom: 9px;
    }

    .payout-stat-value {
        color: #292524;
        font-size: 23px;
        font-weight: 700;
    }

    .payout-stat-note {
        margin-top: 5px;
        color: #a8a29e;
        font-size: 11px;
    }

    .payout-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 16px;
        border: 1px solid #eee7e7;
        border-bottom: 0;
        border-radius: 13px 13px 0 0;
        background: #fff;
    }

    .payout-toolbar h2 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
    }

    .payout-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .payout-filter input,
    .payout-filter select {
        min-height: 39px;
        padding: 8px 11px;
        border: 1px solid #e7e5e4;
        border-radius: 8px;
        background: #fff;
        color: #44403c;
        font-size: 12px;
    }

    .payout-filter input {
        min-width: 210px;
    }

    .payout-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 12px;
        border: 0;
        border-radius: 8px;
        cursor: pointer;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .payout-button-primary {
        background: #be185d;
        color: #fff;
    }

    .payout-button-primary:hover {
        background: #9d174d;
        color: #fff;
    }

    .payout-button-light {
        background: #f5f5f4;
        color: #57534e;
    }

    .payout-button-danger {
        background: #fff1f2;
        color: #be123c;
    }

    .payout-table-wrap {
        overflow-x: auto;
        border: 1px solid #eee7e7;
        border-radius: 0 0 13px 13px;
        background: #fff;
    }

    .payout-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .payout-table th {
        padding: 13px 14px;
        background: #faf8f8;
        color: #78716c;
        text-align: left;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
        white-space: nowrap;
    }

    .payout-table td {
        padding: 15px 14px;
        border-top: 1px solid #f1eeee;
        vertical-align: top;
        font-size: 12px;
    }

    .payout-main-text {
        color: #292524;
        font-weight: 700;
    }

    .payout-sub-text {
        display: block;
        margin-top: 5px;
        color: #a8a29e;
        font-size: 11px;
        line-height: 1.5;
    }

    .payout-money {
        font-weight: 700;
        color: #292524;
        white-space: nowrap;
    }

    .payout-status {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .payout-status-pending {
        background: #fff7ed;
        color: #c2410c;
    }

    .payout-status-processing {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .payout-status-paid {
        background: #ecfdf5;
        color: #047857;
    }

    .payout-status-failed {
        background: #fff1f2;
        color: #be123c;
    }

    .payout-actions {
        min-width: 210px;
    }

    .payout-actions details {
        margin-top: 8px;
    }

    .payout-actions summary {
        color: #9d174d;
        cursor: pointer;
        font-size: 11px;
        font-weight: 700;
    }

    .payout-action-form {
        display: grid;
        gap: 9px;
        min-width: 220px;
        margin-top: 10px;
        padding: 12px;
        border: 1px solid #f1e4e8;
        border-radius: 9px;
        background: #fffafa;
    }

    .payout-action-form label {
        display: block;
        margin-bottom: 5px;
        color: #57534e;
        font-size: 11px;
        font-weight: 700;
    }

    .payout-action-form input,
    .payout-action-form textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 9px;
        border: 1px solid #e7e5e4;
        border-radius: 7px;
        background: #fff;
        font-size: 11px;
    }

    .payout-action-form textarea {
        min-height: 65px;
        resize: vertical;
    }

    .payout-proof-link {
        display: inline-block;
        margin-top: 7px;
        color: #be185d;
        font-size: 11px;
        font-weight: 700;
        text-decoration: underline;
    }

    .payout-empty {
        padding: 45px 20px !important;
        color: #a8a29e;
        text-align: center;
    }

    .payout-pagination {
        padding: 16px;
        border-top: 1px solid #f1eeee;
    }

    @media (max-width: 900px) {
        .payout-stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .payout-heading {
            display: block;
        }

        .payout-heading h1 {
            font-size: 23px;
        }

        .payout-stat-grid {
            grid-template-columns: 1fr 1fr;
            gap: 9px;
        }

        .payout-stat {
            padding: 13px;
        }

        .payout-stat-value {
            font-size: 18px;
        }

        .payout-toolbar {
            align-items: stretch;
        }

        .payout-filter {
            width: 100%;
        }

        .payout-filter input,
        .payout-filter select {
            width: 100%;
        }
    }
</style>

<div class="payout-page">
    <div class="payout-heading">
        <div>
            <h1>Pencairan Dana</h1>
            <p>Kelola pengajuan pencairan dana yang dikirim oleh penjual.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="payout-alert payout-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="payout-alert payout-alert-error">
            <strong>Proses belum berhasil.</strong>
            <ul style="margin:8px 0 0 18px;padding:0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="payout-info">
        <strong>Informasi pengajuan pencairan</strong><br>
        Halaman ini hanya menampilkan pengajuan pencairan yang telah dikirim oleh penjual.
        Rekening tujuan menggunakan rekening utama yang didaftarkan penjual.
        Admin memproses nominal sesuai pengajuan. Setelah transfer dilakukan, admin wajib
        mengisi nomor referensi dan mengunggah bukti transfer.
    </div>

    <div class="payout-stat-grid">
        <div class="payout-stat">
            <div class="payout-stat-label">Total Pengajuan</div>
            <div class="payout-stat-value">
                {{ number_format($statistics['total'], 0, ',', '.') }}
            </div>
            <div class="payout-stat-note">Seluruh pengajuan penjual</div>
        </div>

        <div class="payout-stat">
            <div class="payout-stat-label">Menunggu</div>
            <div class="payout-stat-value">
                {{ number_format($statistics['pending'], 0, ',', '.') }}
            </div>
            <div class="payout-stat-note">Menunggu tindakan admin</div>
        </div>

        <div class="payout-stat">
            <div class="payout-stat-label">Sedang Diproses</div>
            <div class="payout-stat-value">
                {{ number_format($statistics['processing'], 0, ',', '.') }}
            </div>
            <div class="payout-stat-note">Transfer sedang ditangani</div>
        </div>

        <div class="payout-stat">
            <div class="payout-stat-label">Sudah Dibayar</div>
            <div class="payout-stat-value">
                {{ number_format($statistics['paid'], 0, ',', '.') }}
            </div>
            <div class="payout-stat-note">Pengajuan berhasil dibayar</div>
        </div>

        <div class="payout-stat">
            <div class="payout-stat-label">Gagal</div>
            <div class="payout-stat-value">
                {{ number_format($statistics['failed'], 0, ',', '.') }}
            </div>
            <div class="payout-stat-note">Pengajuan gagal diproses</div>
        </div>

        <div class="payout-stat">
            <div class="payout-stat-label">Total Dana Dicairkan</div>
            <div class="payout-stat-value" style="font-size:18px;">
                Rp{{ number_format((float) $statistics['total_paid'], 0, ',', '.') }}
            </div>
            <div class="payout-stat-note">Akumulasi pengajuan yang dibayar</div>
        </div>
    </div>

    <div class="payout-toolbar">
        <h2>Daftar Pengajuan Pencairan</h2>

        <form action="{{ route('admin.payouts.index') }}" method="GET" class="payout-filter">
            <input
                type="text"
                name="q"
                value="{{ $keyword }}"
                placeholder="Cari toko atau rekening penjual..."
            >

            <select name="status">
                <option value="">Semua Status</option>
                @foreach ($statusLabels as $value => $label)
                    <option value="{{ $value }}" @selected($selectedStatus === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="payout-button payout-button-primary">
                Terapkan
            </button>

            <a href="{{ route('admin.payouts.index') }}" class="payout-button payout-button-light">
                Reset
            </a>
        </form>
    </div>

    <div class="payout-table-wrap">
        <table class="payout-table">
            <thead>
                <tr>
                    <th>ID Pengajuan</th>
                    <th>Penjual</th>
                    <th>Rekening Tujuan</th>
                    <th>Nominal Pengajuan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Tindakan Admin</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($payouts as $payout)
                    <tr>
                        <td>
                            <span class="payout-main-text">
                                Pengajuan #{{ $payout->id }}
                            </span>
                            <span class="payout-sub-text">
                                ID Penjual: {{ $payout->seller_profile_id }}
                            </span>
                        </td>

                        <td>
                            <span class="payout-main-text">
                                {{ $payout->sellerProfile?->store_name ?? 'Toko tidak tersedia' }}
                            </span>
                            <span class="payout-sub-text">
                                {{ $payout->sellerProfile?->user?->name ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="payout-main-text">
                                {{ $payout->bank_name ?: 'Bank tidak tersedia' }}
                            </span>
                            <span class="payout-sub-text">
                                {{ $payout->account_number ?: '-' }}<br>
                                a.n. {{ $payout->account_holder ?: '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="payout-sub-text">Nominal yang diajukan</span>
                            <div class="payout-money" style="color:#047857;">
                                Rp{{ number_format((float) $payout->amount, 0, ',', '.') }}
                            </div>
                        </td>

                        <td>
                            <span class="payout-status {{ $statusClasses[$payout->status] ?? 'payout-status-pending' }}">
                                {{ $statusLabels[$payout->status] ?? ucfirst($payout->status) }}
                            </span>

                            @if ($payout->note)
                                <span class="payout-sub-text">
                                    Catatan: {{ $payout->note }}
                                </span>
                            @endif

                            @if ($payout->status === 'paid')
                                <span class="payout-sub-text">
                                    Referensi: {{ $payout->reference ?? '-' }}
                                </span>

                                <span class="payout-sub-text">
                                    Dibayar: {{ $payout->paid_at?->format('d/m/Y H:i') ?? '-' }}
                                </span>

                                <span class="payout-sub-text">
                                    Admin: {{ $payout->paidBy?->name ?? '-' }}
                                </span>

                                @if ($payout->proof_path)
                                    <a
                                        href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($payout->proof_path) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="payout-proof-link"
                                    >
                                        Lihat Bukti Transfer
                                    </a>
                                @endif
                            @endif
                        </td>

                        <td>
                            <span class="payout-sub-text" style="margin-top:0;">
                                {{ $payout->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </span>
                        </td>

                        <td class="payout-actions">
                            @if ($payout->status === 'pending')
                                <form
                                    action="{{ route('admin.payouts.process', $payout->id) }}"
                                    method="POST"
                                    style="margin-bottom:9px;"
                                >
                                    @csrf

                                    <button type="submit" class="payout-button payout-button-primary">
                                        Mulai Proses
                                    </button>
                                </form>

                            @elseif ($payout->status === 'processing')
                                <details>
                                    <summary>Konfirmasi Sudah Ditransfer</summary>

                                    <form
                                        action="{{ route('admin.payouts.mark-paid', $payout->id) }}"
                                        method="POST"
                                        enctype="multipart/form-data"
                                        class="payout-action-form"
                                    >
                                        @csrf

                                        <div>
                                            <label>Nomor Referensi Transfer</label>
                                            <input
                                                type="text"
                                                name="reference"
                                                maxlength="100"
                                                placeholder="Masukkan nomor referensi"
                                                required
                                            >
                                        </div>

                                        <div>
                                            <label>Bukti Transfer (JPG, PNG, PDF - Maks. 5 MB)</label>
                                            <input
                                                type="file"
                                                name="proof"
                                                accept=".jpg,.jpeg,.png,.pdf"
                                                required
                                            >
                                        </div>

                                        <button type="submit" class="payout-button payout-button-primary">
                                            Simpan Konfirmasi
                                        </button>
                                    </form>
                                </details>

                                <details>
                                    <summary style="color:#be123c;">
                                        Tandai Pencairan Gagal
                                    </summary>

                                    <form
                                        action="{{ route('admin.payouts.mark-failed', $payout->id) }}"
                                        method="POST"
                                        class="payout-action-form"
                                    >
                                        @csrf

                                        <div>
                                            <label>Alasan Kegagalan</label>
                                            <textarea
                                                name="note"
                                                minlength="5"
                                                maxlength="500"
                                                placeholder="Tuliskan alasan pencairan gagal..."
                                                required
                                            ></textarea>
                                        </div>

                                        <button type="submit" class="payout-button payout-button-danger">
                                            Simpan Status Gagal
                                        </button>
                                    </form>
                                </details>

                            @elseif ($payout->status === 'paid')
                                <span class="payout-sub-text">
                                    Pengajuan telah selesai dibayar.
                                </span>

                            @elseif ($payout->status === 'failed')
                                <span class="payout-sub-text">
                                    Pengajuan gagal. Saldo yang dialokasikan telah tersedia kembali.
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="payout-empty">
                            Belum ada pengajuan pencairan dari penjual.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($payouts->hasPages())
            <div class="payout-pagination">
                {{ $payouts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection