@extends('layouts.buyer')

@section('title', 'Detail Produk')

@section('buyer-content')

@php
    $conditionLabels = [
        'like_new' => 'Seperti Baru',
        'good' => 'Baik',
        'fair' => 'Cukup',
        'needs_repair' => 'Perlu Perbaikan',
    ];

    $seller = $product->sellerProfile;
    $mainImage = $product->primaryImage ?? $product->images->first();
@endphp

<style>
.product-detail-page {
    --detail-red: #D6232A;
    --detail-red-dark: #B31B21;
    --detail-soft: #FDECEC;
    --detail-line: #F5C6C8;
    --detail-text: #292536;
    --detail-muted: #77717A;

    width: 100%;
    max-width: 900px;
    margin: 0 auto;
    padding: 18px 20px 32px;
    color: var(--detail-text);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 12px;
}

.product-detail-page,
.product-detail-page * {
    box-sizing: border-box;
}

.product-detail-page a {
    text-decoration: none;
}

/* KEMBALI */

.detail-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 15px;
    color: #9f334d;
    font-size: 12px;
    font-weight: 700;
}

.detail-back:hover {
    color: var(--detail-red);
}

/* KARTU UTAMA */

.detail-main-card {
    display: grid;
    grid-template-columns: minmax(0, 0.85fr) minmax(0, 1fr);
    align-items: start;
    gap: 18px;
    padding: 14px;
    background: #fff;
    border: 1px solid #f1e5e7;
    border-radius: 15px;
    box-shadow: 0 5px 18px rgba(120, 40, 55, .04);
}

/* GALERI FOTO */

.detail-gallery {
    width: 100%;
    max-width: 270px;
}

.detail-gallery-main {
    width: 100%;
    aspect-ratio: 3 / 4;
    display: grid;
    place-items: center;
    overflow: hidden;
    border-radius: 11px;
    background: #fff7f7;
}

.detail-gallery-main img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    object-position: center;
}

.detail-no-image {
    color: #b7a1a5;
    font-size: 11px;
}

.detail-gallery-thumbnails {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 6px;
    margin-top: 8px;
}

.detail-gallery-thumbnails img {
    width: 100%;
    height: 53px;
    display: block;
    object-fit: cover;
    border: 1px solid #f1e5e7;
    border-radius: 7px;
    background: #fff7f7;
    cursor: pointer;
    transition: border-color .2s ease, opacity .2s ease;
}

.detail-gallery-thumbnails img:hover {
    border: 2px solid #be405b;
    opacity: .85;
}

/* INFORMASI PRODUK */

.detail-information {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    min-width: 0;
}

.detail-category {
    display: inline-flex;
    padding: 6px 10px;
    border-radius: 6px;
    background: var(--detail-soft);
    color: var(--detail-red-dark);
    font-size: 10px;
    font-weight: 800;
}

.detail-title {
    margin: 12px 0 6px;
    font-size: 22px;
    line-height: 1.35;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.detail-price {
    margin-top: 6px;
    color: var(--detail-red);
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -.5px;
}

.detail-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin: 13px 0;
}

.detail-meta span {
    padding: 6px 9px;
    border: 1px solid #f4dfe2;
    border-radius: 7px;
    background: #fff9f9;
    color: #76545c;
    font-size: 10px;
    font-weight: 700;
}

.detail-stock {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 14px;
    color: #27834b;
    font-size: 11px;
    font-weight: 700;
}

.detail-stock::before {
    content: '';
    width: 7px;
    height: 7px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #22a45a;
}

.detail-stock.out {
    color: #c03939;
}

.detail-stock.out::before {
    background: #dc2626;
}

/* INFORMASI PENJUAL */

.detail-seller {
    width: 100%;
    padding: 12px;
    border: 1px solid #f2e4e6;
    border-radius: 9px;
    background: #fffafa;
}

.detail-seller-label {
    display: block;
    margin-bottom: 6px;
    color: #9b7c82;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .5px;
    text-transform: uppercase;
}

.detail-seller strong {
    font-size: 12px;
}

.detail-seller p {
    margin: 4px 0 0;
    color: var(--detail-muted);
    font-size: 10px;
}

/* CHAT PENJUAL */

.detail-chat-form {
    width: 100%;
    margin-top: 10px;
}

.detail-chat-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 38px;
    padding: 8px 13px;
    border: 1px solid var(--detail-red);
    border-radius: 9px;
    background: #fff;
    color: var(--detail-red);
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.detail-chat-button:hover {
    background: var(--detail-soft);
}

/* PEMBELIAN */

.detail-purchase {
    width: 100%;
    margin-top: 14px;
    padding: 13px;
    border: 1px solid #f1e1e4;
    border-radius: 10px;
    background: #fffafa;
}

.detail-purchase label {
    display: block;
    margin-bottom: 8px;
    font-size: 11px;
    font-weight: 800;
}

.detail-purchase input {
    width: 95px;
    height: 35px;
    padding: 7px 9px;
    border: 1px solid #e7cbd0;
    border-radius: 7px;
    outline: none;
    font: inherit;
    font-size: 11px;
}

.detail-purchase input:focus {
    border-color: var(--detail-red);
    box-shadow: 0 0 0 3px var(--detail-soft);
}

.detail-purchase-buttons {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 7px;
    margin-top: 11px;
}

.detail-buy-button,
.detail-cart-button {
    min-height: 37px;
    padding: 8px 9px;
    border-radius: 7px;
    font-family: inherit;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s ease;
}

.detail-buy-button {
    border: 1px solid var(--detail-red);
    background: var(--detail-red);
    color: #fff;
}

.detail-buy-button:hover {
    background: var(--detail-red-dark);
}

.detail-cart-button {
    border: 1px solid var(--detail-red);
    background: #fff;
    color: var(--detail-red);
}

.detail-cart-button:hover {
    background: var(--detail-soft);
}

.detail-cart-link {
    display: block;
    margin-top: 10px;
    color: #a33e54;
    font-size: 10px;
    font-weight: 700;
    text-align: center;
}

/* PESAN NOTIFIKASI */

.detail-feedback {
    width: 100%;
    margin-top: 11px;
    padding: 10px 12px;
    border-radius: 8px;
    font-size: 11px;
    line-height: 1.6;
}

.detail-feedback.error {
    background: #fff0f0;
    color: #a52828;
}

.detail-feedback.success {
    background: #edf9f0;
    color: #237541;
}

/* DESKRIPSI DAN KONDISI PRODUK */

.detail-extra-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.5fr) minmax(0, .8fr);
    gap: 12px;
    margin-top: 13px;
}

.detail-extra-card {
    padding: 14px;
    border: 1px solid #f1e5e7;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 4px 14px rgba(120, 40, 55, .03);
}

.detail-extra-card h2 {
    margin: 0 0 10px;
    font-size: 13px;
    font-weight: 800;
}

.detail-extra-card p {
    margin: 0;
    color: #655e65;
    font-size: 11px;
    line-height: 1.8;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

.detail-defect-card {
    border-color: #f3dfc4;
    background: #fffcf7;
}

.detail-defect-card h2 {
    color: #9a6426;
}

.detail-empty-defect {
    color: #8b8177 !important;
}

/* RESPONSIVE */

@media (max-width: 800px) {
    .detail-main-card {
        grid-template-columns: minmax(0, 1fr);
        gap: 17px;
    }

    .detail-gallery {
        max-width: 270px;
        margin: 0 auto;
    }

    .detail-information {
        width: 100%;
    }

    .detail-extra-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 520px) {
    .product-detail-page {
        padding: 15px 12px 28px;
    }

    .detail-main-card {
        padding: 11px;
        gap: 15px;
    }

    .detail-gallery {
        max-width: 250px;
    }

    .detail-gallery-thumbnails img {
        height: 48px;
    }

    .detail-title {
        font-size: 20px;
    }

    .detail-price {
        font-size: 22px;
    }

    .detail-purchase-buttons {
        grid-template-columns: 1fr;
    }

    .detail-extra-card {
        padding: 12px;
    }
}
</style>

<div class="product-detail-page">

    <a href="{{ route('buyer.home') }}#produk" class="detail-back">
        <span>&larr;</span>
        Kembali ke daftar produk
    </a>

    <section class="detail-main-card">

        {{-- GALERI FOTO PRODUK --}}
        <div class="detail-gallery">

            <div class="detail-gallery-main" id="detailGalleryMain">
                @if($mainImage && $mainImage->image_path)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::url($mainImage->image_path) }}"
                        alt="{{ $product->name }}"
                    >
                @else
                    <span class="detail-no-image">
                        Foto produk belum tersedia
                    </span>
                @endif
            </div>

            @if($product->images->count() > 1)
                <div
                    class="detail-gallery-thumbnails"
                    id="detailGalleryThumbnails"
                >
                    @foreach($product->images as $image)
                        @if($image->image_path)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::url($image->image_path) }}"
                                alt="Foto {{ $product->name }}"
                                loading="lazy"
                            >
                        @endif
                    @endforeach
                </div>
            @endif

        </div>

        {{-- INFORMASI PRODUK --}}
        <div class="detail-information">

            <span class="detail-category">
                {{ $product->category?->name ?? 'Lainnya' }}
            </span>

            <h1 class="detail-title">{{ $product->name }}</h1>

            <div class="detail-price">
                Rp{{ number_format((float) $product->price, 0, ',', '.') }}
            </div>

            <div class="detail-meta">
                <span>{{ $conditionLabels[$product->item_condition] ?? 'Barang Bekas' }}</span>
                <span>Stok {{ $product->stock }}</span>
                <span>{{ number_format((int) $product->weight_gram) }} gram</span>
            </div>

            <div class="detail-stock {{ $product->stock > 0 ? '' : 'out' }}">
                {{ $product->stock > 0 ? 'Produk tersedia' : 'Stok produk habis' }}
            </div>

            <div class="detail-seller">
                <span class="detail-seller-label">Informasi Penjual</span>

                <strong>{{ $seller?->store_name ?? 'Penjual' }}</strong>

                @if($seller?->user)
                    <p>{{ $seller->user->name }}</p>
                @endif
            </div>

            @if(auth()->check() && auth()->user()->isBuyer() && $seller && $seller->user_id !== auth()->id())
                <form
                    method="POST"
                    action="{{ route('buyer.chats.start', $product) }}"
                    class="detail-chat-form"
                >
                    @csrf

                    <button type="submit" class="detail-chat-button">
                        <span>💬</span>
                        Chat Penjual
                    </button>
                </form>
            @endif

            @if ($errors->any())
                <div class="detail-feedback error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="detail-feedback success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($product->stock > 0)
                <form
                    action="{{ route('buyer.cart.store', $product->id) }}"
                    method="POST"
                    class="detail-purchase"
                >
                    @csrf

                    <label for="quantity">Jumlah Produk</label>

                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        value="{{ old('quantity', 1) }}"
                        min="1"
                        max="{{ min(99, $product->stock) }}"
                        required
                    >

                    <div class="detail-purchase-buttons">
                        <button
                            type="submit"
                            name="action"
                            value="buy_now"
                            class="detail-buy-button"
                        >
                            Beli Sekarang
                        </button>

                        <button
                            type="submit"
                            name="action"
                            value="cart"
                            class="detail-cart-button"
                        >
                            Masukkan Keranjang
                        </button>
                    </div>

                    <a href="{{ route('buyer.cart.index') }}" class="detail-cart-link">
                        Lihat Keranjang Belanja &rarr;
                    </a>
                </form>
            @endif

        </div>
    </section>

    {{-- DESKRIPSI DAN CATATAN KONDISI --}}
    <section class="detail-extra-grid">

        <div class="detail-extra-card">
            <h2>Deskripsi Produk</h2>
            <p>{{ $product->description ?: 'Belum ada deskripsi produk.' }}</p>
        </div>

        <div class="detail-extra-card detail-defect-card">
            <h2>Catatan Kondisi Barang</h2>
            <p class="{{ $product->defect_notes ? '' : 'detail-empty-defect' }}">{{ $product->defect_notes ?: 'Tidak ada catatan kekurangan barang dari penjual.' }}</p>
        </div>

    </section>

</div>

{{-- JAVASCRIPT GALERI FOTO --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const mainContainer = document.getElementById('detailGalleryMain');
    const thumbnailsContainer = document.getElementById('detailGalleryThumbnails');

    if (!mainContainer || !thumbnailsContainer) {
        return;
    }

    thumbnailsContainer.addEventListener('click', function (event) {
        const clickedImage = event.target.closest('img');

        if (!clickedImage || !thumbnailsContainer.contains(clickedImage)) {
            return;
        }

        const mainImage = mainContainer.querySelector('img');

        if (!mainImage) {
            return;
        }

        // Simpan foto utama sebelumnya.
        const oldMainSrc = mainImage.src;
        const oldMainAlt = mainImage.alt;

        // Foto thumbnail menjadi foto utama.
        mainImage.src = clickedImage.src;
        mainImage.alt = clickedImage.alt;

        // Foto utama sebelumnya berpindah ke thumbnail yang diklik.
        clickedImage.src = oldMainSrc;
        clickedImage.alt = oldMainAlt;
    });
});
</script>

@endsection