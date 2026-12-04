
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<div class="tm-page-heading">
    <div>
        <h1 class="tm-page-title">Dashboard Admin</h1>
        <p class="tm-page-description">
            Selamat datang di panel pengelolaan TRUSTMARKET.
        </p>
    </div>

    <span class="tm-badge tm-badge-info">
        Administrator
    </span>
</div>

<div class="tm-card" style="margin-top: 24px;">
    <h3 style="margin: 0 0 8px; font-size: 16px;">
        Layout Admin Berhasil Dimuat
    </h3>

    <p style="margin: 0; color: #64748b;">
        Sidebar dan navbar TRUSTMARKET sudah terpasang.
        Selanjutnya, bagian ini akan dikembangkan menjadi
        dashboard yang menampilkan informasi pengguna,
        penjual, produk, dan transaksi.
    </p>
</div>

@endsection
