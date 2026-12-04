 @extends('layouts.admin')

@section('title', 'Detail Pengguna')

@section('content')
<style>
    .um-page {
        color: #3f2630;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .um-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .um-title {
        margin: 0;
        font-size: 24px;
        font-weight: 800;
        color: #3f2630;
    }

    .um-description {
        margin-top: 6px;
        color: #8b747c;
        font-size: 13px;
    }

    .um-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border: 1px solid #f1dce1;
        border-radius: 11px;
        background: #fff;
        color: #79545f;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .um-back:hover {
        background: #fff1f3;
        color: #be405b;
    }

    .um-grid {
        display: grid;
        grid-template-columns: minmax(260px, 1fr) minmax(0, 2fr);
        gap: 20px;
    }

    .um-card {
        background: #fff;
        border: 1px solid #f1e2e6;
        border-radius: 17px;
        padding: 23px;
        box-shadow: 0 4px 15px rgba(80, 35, 48, .035);
    }

    .um-profile {
        text-align: center;
    }

    .um-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 78px;
        height: 78px;
        margin: 0 auto 15px;
        border-radius: 24px;
        background: #fff0f2;
        color: #be405b;
        font-size: 30px;
        font-weight: 800;
    }

    .um-name {
        margin: 0;
        color: #3f2630;
        font-size: 19px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .um-email {
        margin-top: 6px;
        color: #927b83;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .um-badges {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 7px;
        margin-top: 15px;
    }

    .um-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
    }

    .um-role {
        color: #a83d57;
        background: #fff0f2;
    }

    .um-active {
        color: #16804d;
        background: #eaf8f0;
    }

    .um-inactive {
        color: #c23e4d;
        background: #fff0f0;
    }

    .um-divider {
        height: 1px;
        margin: 22px 0;
        background: #f3e9ec;
    }

    .um-info-list {
        display: grid;
        gap: 17px;
    }

    .um-label {
        margin-bottom: 5px;
        color: #a18b92;
        font-size: 11px;
        font-weight: 600;
    }

    .um-value {
        color: #503943;
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .um-action {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 12px;
        border: 0;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .um-action-danger {
        background: #fff0f1;
        color: #c43f55;
    }

    .um-action-danger:hover {
        background: #ffe1e5;
    }

    .um-action-success {
        background: #eaf8f0;
        color: #16804d;
    }

    .um-action-success:hover {
        background: #d8f2e4;
    }

    .um-section-title {
        margin: 0;
        color: #3f2630;
        font-size: 15px;
        font-weight: 800;
    }

    .um-section-description {
        margin-top: 5px;
        color: #a18b92;
        font-size: 11px;
    }

    .um-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 13px;
        background: #fff0f2;
        color: #be405b;
    }

    .um-store-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
        margin-top: 22px;
    }

    .um-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-top: 20px;
    }

    .um-stat {
        padding: 17px;
        border: 1px solid #f3e6e9;
        border-radius: 13px;
        background: #fffafb;
    }

    .um-stat-icon {
        color: #be405b;
    }

    .um-stat-number {
        margin-top: 13px;
        color: #3f2630;
        font-size: 25px;
        font-weight: 800;
    }

    .um-stat-label {
        margin-top: 5px;
        color: #917a82;
        font-size: 11px;
        line-height: 1.5;
    }

    .um-alert {
        margin-bottom: 20px;
        padding: 13px 16px;
        border: 1px solid #bce9cd;
        border-radius: 12px;
        background: #effaf3;
        color: #187447;
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .um-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 560px) {
        .um-card {
            padding: 17px;
        }

        .um-store-grid {
            grid-template-columns: 1fr;
        }

        .um-stats {
            grid-template-columns: 1fr;
        }

        .um-heading {
            align-items: flex-start;
        }
    }
</style>

<div class="um-page">

    {{-- HEADER --}}
    <div class="um-heading">
        <div>
            <h1 class="um-title">Detail Pengguna</h1>
            <p class="um-description">
                Informasi lengkap akun pengguna TRUSTMARKET.
            </p>
        </div>

        <a href="{{ route('admin.users.index') }}" class="um-back">
            <i data-lucide="arrow-left" style="width:16px;height:16px;"></i>
            Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="um-alert">
            <i data-lucide="check-circle" style="width:16px;height:16px;display:inline-block;vertical-align:middle;margin-right:5px;"></i>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="um-alert" style="border-color:#fecaca;background:#fff1f2;color:#be405b;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="um-grid">

        {{-- PROFIL PENGGUNA --}}
        <div class="um-card">
            <div class="um-profile">

                <div class="um-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <h2 class="um-name">{{ $user->name }}</h2>

                <p class="um-email">{{ $user->email }}</p>

                <div class="um-badges">
                    @php
                        $roles = [
                            'admin' => 'Administrator',
                            'seller' => 'Penjual',
                            'buyer' => 'Pembeli',
                        ];
                    @endphp

                    <span class="um-badge um-role">
                        {{ $roles[$user->role] ?? ucfirst($user->role) }}
                    </span>

                    @if ($user->is_active)
                        <span class="um-badge um-active">Aktif</span>
                    @else
                        <span class="um-badge um-inactive">Nonaktif</span>
                    @endif
                </div>
            </div>

            <div class="um-divider"></div>

            {{-- INFORMASI DASAR --}}
            <div class="um-info-list">

                <div>
                    <div class="um-label">Nomor Telepon</div>
                    <div class="um-value">
                        {{ $user->phone ?: 'Belum diisi' }}
                    </div>
                </div>

                <div>
                    <div class="um-label">Tanggal Bergabung</div>
                    <div class="um-value">
                        {{ $user->created_at?->format('d F Y, H:i') ?? '—' }}
                    </div>
                </div>

                <div>
                    <div class="um-label">Email Terverifikasi</div>
                    <div class="um-value">
                        {{ $user->email_verified_at ? 'Sudah terverifikasi' : 'Belum terverifikasi' }}
                    </div>
                </div>

            </div>

            {{-- AKSI AKUN --}}
            @if (!$user->isAdmin())
                <div class="um-divider"></div>

                @if ($user->is_active)
                    <form action="{{ route('admin.users.deactivate', $user->id) }}"
                          method="POST"
                          onsubmit="return confirm('Apakah Anda yakin ingin menonaktifkan akun pengguna ini?')">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="um-action um-action-danger">
                            <i data-lucide="user-x" style="width:17px;height:17px;"></i>
                            Nonaktifkan Akun
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.users.activate', $user->id) }}"
                          method="POST"
                          onsubmit="return confirm('Apakah Anda yakin ingin mengaktifkan kembali akun pengguna ini?')">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="um-action um-action-success">
                            <i data-lucide="user-check" style="width:17px;height:17px;"></i>
                            Aktifkan Kembali
                        </button>
                    </form>
                @endif
            @endif
        </div>

        {{-- INFORMASI AKUN --}}
        <div style="display:flex;flex-direction:column;gap:20px;min-width:0;">

            {{-- INFORMASI TOKO --}}
            @if ($user->sellerProfile)
                <div class="um-card">

                    <div style="display:flex;align-items:center;gap:12px;">
                        <div class="um-section-icon">
                            <i data-lucide="store" style="width:21px;height:21px;"></i>
                        </div>

                        <div>
                            <h3 class="um-section-title">Informasi Toko</h3>
                            <p class="um-section-description">Data profil penjual</p>
                        </div>
                    </div>

                    <div class="um-store-grid">

                        <div>
                            <div class="um-label">Nama Toko</div>
                            <div class="um-value">
                                {{ $user->sellerProfile->store_name ?: 'Belum diisi' }}
                            </div>
                        </div>

                        <div>
                            <div class="um-label">Kota</div>
                            <div class="um-value">
                                {{ $user->sellerProfile->city ?: 'Belum diisi' }}
                            </div>
                        </div>

                        <div>
                            <div class="um-label">Status Toko</div>
                            <div class="um-value" style="color:{{ $user->sellerProfile->is_store_active ? '#16804d' : '#917a82' }};">
                                {{ $user->sellerProfile->is_store_active ? 'Aktif' : 'Tidak Aktif' }}
                            </div>
                        </div>

                        <div>
                            <div class="um-label">Rating Toko</div>
                            <div class="um-value">
                                {{ number_format((float) $user->sellerProfile->rating_average, 1) }}
                                ({{ $user->sellerProfile->rating_count }} ulasan)
                            </div>
                        </div>

                    </div>
                </div>
            @endif

            {{-- RINGKASAN AKTIVITAS --}}
            <div class="um-card">

                <h3 class="um-section-title">Ringkasan Aktivitas</h3>
                <p class="um-section-description">
                    Ringkasan aktivitas transaksi dan laporan pengguna.
                </p>

                <div class="um-stats">

                    <div class="um-stat">
                        <div class="um-stat-icon">
                            <i data-lucide="shopping-bag" style="width:21px;height:21px;"></i>
                        </div>

                        <div class="um-stat-number">
                            {{ number_format($details['transactions_as_buyer'] ?? 0) }}
                        </div>

                        <div class="um-stat-label">
                            Transaksi sebagai pembeli
                        </div>
                    </div>

                    <div class="um-stat">
                        <div class="um-stat-icon">
                            <i data-lucide="store" style="width:21px;height:21px;"></i>
                        </div>

                        <div class="um-stat-number">
                            {{ number_format($details['transactions_as_seller'] ?? 0) }}
                        </div>

                        <div class="um-stat-label">
                            Transaksi sebagai penjual
                        </div>
                    </div>

                    <div class="um-stat">
                        <div class="um-stat-icon">
                            <i data-lucide="flag" style="width:21px;height:21px;"></i>
                        </div>

                        <div class="um-stat-number">
                            {{ number_format($details['reports_received'] ?? 0) }}
                        </div>

                        <div class="um-stat-label">
                            Laporan diterima
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection