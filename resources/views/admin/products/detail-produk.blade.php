@extends('layouts.admin')

@section('title', 'Detail Produk')

@section('content')
@php
    $statusLabels = [
        'draft' => 'Draft',
        'active' => 'Aktif',
        'inactive' => 'Nonaktif',
        'banned' => 'Diblokir',
    ];

    $statusColors = [
        'draft' => ['#92400E', '#FEF3C7'],
        'active' => ['#15703A', '#E3F6EA'],
        'inactive' => ['#6B7280', '#EEEBED'],
        'banned' => ['#B3282E', '#FDECEC'],
    ];

    $conditionLabels = [
        'like_new' => 'Seperti Baru',
        'good' => 'Baik',
        'fair' => 'Cukup',
        'needs_repair' => 'Perlu Perbaikan',
    ];

    $seller = $product->sellerProfile;
    $sellerUser = $seller?->user;
    $statusColor = $statusColors[$product->status] ?? $statusColors['draft'];
@endphp

<style>
.pd {
    --rose: #B84A62;
    --rose-dark: #A03C53;
    --rose-soft: #FBEFF2;
    --ink: #1F2530;
    --muted: #6B7280;
    --line: #EDE6E8;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    color: var(--ink);
}
.pd * { box-sizing: border-box; }
.pd h1,.pd h2,.pd p { margin: 0; }
.pd a { text-decoration: none; }
.pd-header {
    display:flex; justify-content:space-between; align-items:center;
    flex-wrap:wrap; gap:10px; margin-bottom:16px;
}
.pd-header h1 {
    font-family: Georgia,serif; font-size:1.25rem; font-weight:700;
}
.pd-header p { margin-top:4px; color:var(--muted); font-size:.8rem; }
.pd-btn {
    display:inline-flex; align-items:center; justify-content:center;
    gap:6px; padding:9px 13px; border-radius:9px;
    font-size:.78rem; font-weight:700; cursor:pointer;
    border:1px solid var(--line); background:#fff; color:var(--ink);
}
.pd-btn:hover { background:var(--rose-soft); color:var(--rose-dark); }
.pd-alert {
    padding:11px 14px; border-radius:10px; margin-bottom:14px;
    font-size:.8rem; background:#EEF9F2; color:#15703A;
    border:1px solid #CDEBD8;
}
.pd-grid {
    display:grid; grid-template-columns:minmax(0,1.15fr) minmax(300px,.85fr);
    gap:11px; align-items:start;
}
.pd-card {
    background:#fff; border:1px solid var(--line);
    border-radius:13px; overflow:hidden; margin-bottom:15px;
}
.pd-card-head {
    padding:14px 17px; border-bottom:1px solid var(--line);
}
.pd-card-head h2 { font-size:.9rem; font-weight:800; }
.pd-card-body { padding:17px; }
.pd-gallery {
    display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:9px;
}
.pd-image {
    aspect-ratio:3/4; border-radius:12px; overflow:hidden;
    background:#F7F3F5; border:1px solid var(--line);
}
.pd-image img {
    width:100%; height:100%; object-fit:contain; padding:5px;
}
.pd-image-main {
    grid-column:span 3;
    aspect-ratio:3/4;
    max-width:280px;
    margin-inline:auto;
    width:100%;
}
.pd-no-image {
    display:grid; place-items:center; color:#A99BA2;
    font-size:.85rem; min-height:180px; background:#F7F3F5;
    border-radius:12px;
}
.pd-name {
    font-family:Georgia,serif; font-size:1.25rem;
    line-height:1.35; font-weight:700; margin-bottom:10px;
}
.pd-slug { color:var(--muted); font-size:.8rem; overflow-wrap:anywhere; }
.pd-status {
    display:inline-flex; align-items:center; gap:7px;
    padding:7px 13px; border-radius:30px;
    font-size:.78rem; font-weight:800;
}
.pd-status:before {
    content:""; width:7px; height:7px; border-radius:50%;
    background:currentColor;
}
.pd-description {
    color:#4B5563; font-size:.88rem; line-height:1.8;
    overflow-wrap:anywhere;
}
.pd-info {
    display:grid; grid-template-columns:repeat(2,minmax(0,1fr));
    gap:11px;
}
.pd-info-item {
    padding:11px; border:1px solid var(--line);
    border-radius:11px; background:#FCFAFB;
    min-width:0;
}
.pd-info-item small {
    display:block; color:var(--muted); font-size:.74rem;
    margin-bottom:7px;
}
.pd-info-item strong {
    display:block; font-size:.91rem; overflow-wrap:anywhere;
}
.pd-price { color:var(--rose-dark); font-size:1.35rem !important; }
.pd-seller {
    padding:16px; border:1px solid var(--line);
    border-radius:12px; background:#FCFAFB;
}
.pd-seller strong { display:block; font-size:.95rem; }
.pd-seller p { color:var(--muted); font-size:.8rem; margin-top:5px; overflow-wrap:anywhere; }
.pd-form label {
    display:block; font-size:.8rem; font-weight:700;
    margin-bottom:8px;
}
.pd-form select {
    width:100%; height:40px; padding:0 10px;
    border:1px solid var(--line); border-radius:10px;
    background:#fff; font:inherit; font-size:.86rem;
}
.pd-submit {
    width:100%; margin-top:10px; padding:10px;
    border:0; border-radius:10px; background:var(--rose);
    color:#fff; font:inherit; font-weight:800; cursor:pointer;
}
.pd-submit:hover { background:var(--rose-dark); }
.pd-error { color:#B3282E; font-size:.78rem; margin-top:7px; }
@media(max-width:850px) {
    .pd-grid { grid-template-columns:1fr; }
}
@media(max-width:520px) {
    .pd-info { grid-template-columns:1fr; }
    .pd-card-body { padding:16px; }
    .pd-card-head { padding:16px; }
    .pd-header h1 { font-size:1.25rem; }
}

/* Penyesuaian ukuran layout detail produk */
.pd {
    font-size: .9rem;
}
.pd-header {
    gap: 8px;
    margin-bottom: 12px;
}
.pd-header h1 {
    font-size: 1.2rem;
}
.pd-header p {
    font-size: .75rem;
}
.pd-btn {
    padding: 8px 11px;
    font-size: .72rem;
}
.pd-alert {
    padding: 9px 12px;
    margin-bottom: 12px;
    font-size: .75rem;
}
.pd-grid {
    gap: 12px;
}
.pd-card {
    border-radius: 12px;
    margin-bottom: 12px;
}
.pd-card-head {
    padding: 11px 14px;
}
.pd-card-head h2 {
    font-size: .82rem;
}
.pd-card-body {
    padding: 13px;
}
.pd-gallery {
    gap: 8px;
}
.pd-image-main {
    max-width: 320px;
}
.pd-name {
    font-size: 1.15rem;
    margin-bottom: 7px;
}
.pd-info {
    gap: 9px;
}
.pd-info-item {
    padding: 9px;
}
.pd-info-item small {
    font-size: .68rem;
    margin-bottom: 5px;
}
.pd-info-item strong {
    font-size: .82rem;
}
.pd-seller {
    padding: 12px;
}
.pd-form select {
    height: 38px;
    font-size: .78rem;
}
.pd-submit {
    padding: 9px;
    font-size: .8rem;
}
</style>

<div class="pd">

    <div class="pd-header">
        <div>
            <h1>Detail Produk</h1>
            <p>Informasi lengkap produk yang terdaftar di marketplace.</p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="pd-btn">
            ← Kembali ke Daftar Produk
        </a>
    </div>

    @if(session('success'))
        <div class="pd-alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="pd-alert" style="background:#FEF1F1;color:#A32A30;border-color:#F6CFD1;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="pd-grid">

        <div>
            <div class="pd-card">
                <div class="pd-card-head">
                    <h2>Foto Produk</h2>
                </div>

                <div class="pd-card-body">
                    @if($product->images->isNotEmpty())
                        <div class="pd-gallery">
                            @foreach($product->images as $image)
                                <div class="pd-image {{ $image->is_primary ? 'pd-image-main' : '' }}">
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->image_path) }}"
                                        alt="Foto {{ $product->name }}"
                                        loading="lazy"
                                    >
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="pd-no-image">Belum ada foto produk.</div>
                    @endif
                </div>
            </div>

            <div class="pd-card">
                <div class="pd-card-head">
                    <h2>Informasi Produk</h2>
                </div>

                <div class="pd-card-body">
                    <h2 class="pd-name">{{ $product->name }}</h2>
                    <p class="pd-slug">{{ $product->slug }}</p>

                    <div style="margin:17px 0;">
                        <span class="pd-status"
                              style="color:{{ $statusColor[0] }};background:{{ $statusColor[1] }};">
                            {{ $statusLabels[$product->status] ?? ucfirst($product->status) }}
                        </span>
                    </div>

                    <div class="pd-info">
                        <div class="pd-info-item">
                            <small>Harga Produk</small>
                            <strong class="pd-price">
                                Rp{{ number_format((float)$product->price, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="pd-info-item">
                            <small>Stok</small>
                            <strong>{{ number_format($product->stock) }} unit</strong>
                        </div>

                        <div class="pd-info-item">
                            <small>Kategori</small>
                            <strong>{{ $product->category?->name ?? 'Tidak ada kategori' }}</strong>
                        </div>

                        <div class="pd-info-item">
                            <small>Kondisi Barang</small>
                            <strong>{{ $conditionLabels[$product->item_condition] ?? $product->item_condition }}</strong>
                        </div>

                        <div class="pd-info-item">
                            <small>Berat Barang</small>
                            <strong>{{ number_format($product->weight_gram) }} gram</strong>
                        </div>

                        <div class="pd-info-item">
                            <small>Jumlah Detail Transaksi</small>
                            <strong>{{ $product->transactionDetails->count() }} transaksi</strong>
                        </div>
                    </div>

                    <div style="margin-top:24px;">
                        <h2 style="font-size:.92rem;margin-bottom:10px;">Deskripsi Produk</h2>
                        <div class="pd-description">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    </div>

                    @if($product->defect_notes)
                        <div style="margin-top:24px;padding:16px;border:1px solid #F1D3DA;background:#FBEFF2;border-radius:12px;">
                            <h2 style="font-size:.9rem;margin-bottom:8px;color:#A03C53;">Catatan Kekurangan atau Kerusakan</h2>
                            <p class="pd-description">{{ $product->defect_notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div>
            <div class="pd-card">
                <div class="pd-card-head">
                    <h2>Informasi Penjual</h2>
                </div>

                <div class="pd-card-body">
                    <div class="pd-seller">
                        <strong>{{ $seller?->store_name ?? 'Nama toko tidak tersedia' }}</strong>
                        <p>{{ $sellerUser?->name ?? 'Nama penjual tidak tersedia' }}</p>
                        <p>{{ $sellerUser?->email ?? 'Email tidak tersedia' }}</p>
                    </div>
                </div>
            </div>

            <div class="pd-card">
                <div class="pd-card-head">
                    <h2>Kelola Status Produk</h2>
                </div>

                <div class="pd-card-body">
                    <p style="font-size:.83rem;color:#6B7280;line-height:1.7;margin-bottom:18px;">
                        Admin dapat mengubah status produk sesuai hasil pemeriksaan.
                    </p>

                    <form
                        action="{{ route('admin.products.status', $product) }}"
                        method="POST"
                        class="pd-form"
                    >
                        @csrf
                        @method('PATCH')

                        <label for="product_status">Status Produk</label>

                        <select name="status" id="product_status" required>
                            @foreach($statusLabels as $value => $label)
                                <option value="{{ $value }}" @selected($product->status === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" class="pd-submit">
                            Simpan Perubahan Status
                        </button>
                    </form>
                </div>
            </div>

            <div class="pd-card">
                <div class="pd-card-head">
                    <h2>Informasi Pencatatan</h2>
                </div>

                <div class="pd-card-body">
                    <div style="margin-bottom:16px;">
                        <small style="display:block;color:#6B7280;margin-bottom:6px;">Tanggal Ditambahkan</small>
                        <strong style="font-size:.86rem;">
                            {{ $product->created_at?->format('d M Y, H:i') ?? '-' }}
                        </strong>
                    </div>

                    <div>
                        <small style="display:block;color:#6B7280;margin-bottom:6px;">Terakhir Diperbarui</small>
                        <strong style="font-size:.86rem;">
                            {{ $product->updated_at?->format('d M Y, H:i') ?? '-' }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection