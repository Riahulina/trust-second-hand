
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<div class="tm-page-heading">
    <div>
        <h1 class="tm-page-title">Dashboard Admin</h1>
        <p class="tm-page-description">
            Ringkasan aktivitas dan informasi TRUSTMARKET.
        </p>
    </div>

    <span class="tm-badge tm-badge-info">
        Administrator
    </span>
</div>

{{-- RINGKASAN PENGGUNA --}}
<div class="tm-dashboard-section">
    <div class="tm-section-heading">
        <div>
            <h2>Ringkasan Pengguna</h2>
            <p>Informasi akun yang terdaftar di TRUSTMARKET.</p>
        </div>
        <a href="#" class="tm-text-link">Kelola pengguna</a>
    </div>

    <div class="tm-stat-grid">

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Total Pengguna</span>
                <span class="tm-stat-icon blue">
                    <i data-lucide="users"></i>
                </span>
            </div>
            <div class="tm-stat-value">{{ number_format($stats['users']['total']) }}</div>
            <div class="tm-stat-note">Seluruh akun terdaftar</div>
        </div>

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Penjual</span>
                <span class="tm-stat-icon purple">
                    <i data-lucide="store"></i>
                </span>
            </div>
            <div class="tm-stat-value">{{ number_format($stats['users']['sellers']) }}</div>
            <div class="tm-stat-note">Akun dengan role penjual</div>
        </div>

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Pembeli</span>
                <span class="tm-stat-icon green">
                    <i data-lucide="user-round"></i>
                </span>
            </div>
            <div class="tm-stat-value">{{ number_format($stats['users']['buyers']) }}</div>
            <div class="tm-stat-note">Akun dengan role pembeli</div>
        </div>

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Akun Nonaktif</span>
                <span class="tm-stat-icon red">
                    <i data-lucide="user-round-x"></i>
                </span>
            </div>
            <div class="tm-stat-value">{{ number_format($stats['users']['inactive']) }}</div>
            <div class="tm-stat-note">Akun yang dinonaktifkan</div>
        </div>

    </div>
</div>

{{-- AKTIVITAS MARKETPLACE --}}
<div class="tm-dashboard-section">
    <div class="tm-section-heading">
        <div>
            <h2>Aktivitas Marketplace</h2>
            <p>Informasi produk dan aktivitas penjual.</p>
        </div>
    </div>

    <div class="tm-stat-grid">

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Toko Aktif</span>
                <span class="tm-stat-icon green">
                    <i data-lucide="store"></i>
                </span>
            </div>
            <div class="tm-stat-value">{{ number_format($stats['sellers']['active_stores']) }}</div>
            <div class="tm-stat-note">Toko yang sedang aktif</div>
        </div>

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Verifikasi Menunggu</span>
                <span class="tm-stat-icon orange">
                    <i data-lucide="shield-check"></i>
                </span>
            </div>
            <div class="tm-stat-value">{{ number_format($stats['sellers']['pending_verifications']) }}</div>
            <div class="tm-stat-note">Pengajuan verifikasi penjual</div>
        </div>

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Produk Aktif</span>
                <span class="tm-stat-icon blue">
                    <i data-lucide="package-check"></i>
                </span>
            </div>
            <div class="tm-stat-value">{{ number_format($stats['products']['active']) }}</div>
            <div class="tm-stat-note">Produk yang ditampilkan</div>
        </div>

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Produk Diblokir</span>
                <span class="tm-stat-icon red">
                    <i data-lucide="package-x"></i>
                </span>
            </div>
            <div class="tm-stat-value">{{ number_format($stats['products']['banned']) }}</div>
            <div class="tm-stat-note">Produk berstatus banned</div>
        </div>

    </div>
</div>

{{-- TRANSAKSI DAN KEUANGAN --}}
<div class="tm-dashboard-section">
    <div class="tm-section-heading">
        <div>
            <h2>Transaksi dan Keuangan</h2>
            <p>Ringkasan aktivitas transaksi marketplace.</p>
        </div>
    </div>

    <div class="tm-stat-grid tm-stat-grid-three">

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Total Transaksi</span>
                <span class="tm-stat-icon blue">
                    <i data-lucide="shopping-cart"></i>
                </span>
            </div>
            <div class="tm-stat-value">{{ number_format($stats['transactions']['total']) }}</div>
            <div class="tm-stat-note">Seluruh transaksi tercatat</div>
        </div>

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Transaksi Hari Ini</span>
                <span class="tm-stat-icon orange">
                    <i data-lucide="calendar-days"></i>
                </span>
            </div>
            <div class="tm-stat-value">{{ number_format($stats['transactions']['today']) }}</div>
            <div class="tm-stat-note">Berdasarkan tanggal pemesanan</div>
        </div>

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Nilai Penjualan Kotor</span>
                <span class="tm-stat-icon green">
                    <i data-lucide="wallet"></i>
                </span>
            </div>
            <div class="tm-stat-value tm-stat-money">
                Rp {{ number_format($stats['transactions']['gross_sales'], 0, ',', '.') }}
            </div>
            <div class="tm-stat-note">Akumulasi transaksi pada status yang dihitung</div>
        </div>

    </div>
</div>

{{-- PERLU PERHATIAN --}}
<div class="tm-dashboard-section">
    <div class="tm-section-heading">
        <div>
            <h2>Perlu Perhatian</h2>
            <p>Aktivitas yang membutuhkan pemantauan administrator.</p>
        </div>
    </div>

    <div class="tm-stat-grid">

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Refund Berjalan</span>
                <span class="tm-stat-icon orange">
                    <i data-lucide="refresh-ccw"></i>
                </span>
            </div>
            <div class="tm-stat-value">{{ number_format($stats['refunds']['open']) }}</div>
            <div class="tm-stat-note">Permintaan refund yang belum selesai</div>
        </div>

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Refund Disetujui</span>
                <span class="tm-stat-icon blue">
                    <i data-lucide="wallet-cards"></i>
                </span>
            </div>
            <div class="tm-stat-value">{{ number_format($stats['refunds']['awaiting_transfer']) }}</div>
            <div class="tm-stat-note">Menunggu proses pengembalian dana</div>
        </div>

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Laporan Menunggu</span>
                <span class="tm-stat-icon red">
                    <i data-lucide="flag"></i>
                </span>
            </div>
            <div class="tm-stat-value">{{ number_format($stats['reports']['pending']) }}</div>
            <div class="tm-stat-note">Laporan yang belum ditangani</div>
        </div>

        <div class="tm-stat-card">
            <div class="tm-stat-top">
                <span class="tm-stat-label">Pencairan Tertunda</span>
                <span class="tm-stat-icon purple">
                    <i data-lucide="banknote"></i>
                </span>
            </div>
            <div class="tm-stat-value">{{ number_format($stats['payouts']['pending_count']) }}</div>
            <div class="tm-stat-note">
                Rp {{ number_format($stats['payouts']['pending_amount'], 0, ',', '.') }}
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide) {
            lucide.createIcons();
        }
    });
</script>
@endpush