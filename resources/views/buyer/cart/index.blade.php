@extends('layouts.buyer')

@section('title', 'Keranjang Belanja')

@section('buyer-content')

@php
    $groups = $summary['groups'] ?? [];
    $hasIssues = $summary['has_issues'] ?? false;
    $totalAvailable = $summary['total_available'] ?? 0;
    $availableCount = collect($groups)->flatMap(fn ($g) => $g['items'])->where('available', true)->count();
@endphp

<div class="cart-page">
    <div class="cart-container">

        <div class="cart-heading">
            <div>
                <span class="cart-eyebrow">BELANJA ANDA</span>
                <h1>Keranjang Belanja</h1>
                <p>Pilih produk yang ingin dibeli, lalu lanjutkan ke checkout.</p>
            </div>

            <a href="{{ route('buyer.home') }}" class="cart-back-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
                Lanjut Belanja
            </a>
        </div>

        @if (session('success'))
            <div class="cart-alert cart-alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="cart-alert cart-alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="cart-alert cart-alert-error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (count($groups) === 0)
            <div class="cart-empty">
                <div class="cart-empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"/>
                        <circle cx="20" cy="21" r="1"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>
                </div>
                <h2>Keranjangmu masih kosong</h2>
                <p>Yuk, temukan barang menarik yang kamu butuhkan.</p>
                <a href="{{ route('buyer.home') }}" class="cart-primary-button">
                    Mulai Belanja
                </a>
            </div>
        @else

            {{-- Form checkout produk terpilih. Sengaja DI LUAR .cart-layout (grid): kalau ditaruh di dalamnya,
                 form kosong ini ikut menjadi satu kolom grid dan merusak tata letak. Kotak centang di bawah
                 terhubung ke form ini lewat atribut form="selectedCheckoutForm". --}}
            <form
                id="selectedCheckoutForm"
                action="{{ route('buyer.cart.checkout-selected') }}"
                method="POST"
                hidden
            >
                @csrf
            </form>

            <div class="cart-layout">

                <section class="cart-items">

                    <div class="cart-toolbar">
                        <label class="cart-select-all">
                            <input
                                type="checkbox"
                                id="cartSelectAll"
                                {{ $availableCount === 0 ? 'disabled' : '' }}
                            >
                            <span>Pilih semua produk tersedia</span>
                        </label>

                        <span class="cart-toolbar-count" id="cartSelectedCount">0 produk dipilih</span>
                    </div>

                    @foreach ($groups as $group)
                        <article class="cart-store-card">

                            <div class="cart-store-heading">
                                <div class="cart-store-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                         stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 10h18l-1.5-6h-15L3 10z"/>
                                        <path d="M5 10v10h14V10M9 20v-6h6v6"/>
                                    </svg>
                                </div>

                                <div class="cart-store-info">
                                    <strong>{{ $group['seller']['store_name'] ?? 'Toko Penjual' }}</strong>
                                    <span>{{ count($group['items']) }} produk dalam keranjang</span>
                                </div>

                                <span class="cart-store-badge">Toko</span>
                            </div>

                            @foreach ($group['items'] as $item)
                                <div class="cart-product {{ !$item['available'] ? 'is-unavailable' : '' }}">

                                    <label class="cart-check" title="{{ $item['available'] ? 'Pilih produk' : 'Produk tidak bisa dipilih' }}">
                                        <input
                                            type="checkbox"
                                            name="item_ids[]"
                                            value="{{ $item['id'] }}"
                                            form="selectedCheckoutForm"
                                            data-subtotal="{{ $item['subtotal'] }}"
                                            aria-label="Pilih {{ $item['name'] ?? 'produk' }}"
                                            {{ !$item['available'] ? 'disabled' : '' }}
                                        >
                                    </label>

                                    <a
                                        href="{{ !empty($item['product_id']) ? route('buyer.products.show', $item['product_id']) : route('buyer.cart.index') }}"
                                        class="cart-product-image"
                                    >
                                        @if (!empty($item['thumbnail']))
                                            <img
                                                src="{{ $item['thumbnail'] }}"
                                                alt="{{ $item['name'] ?? 'Produk' }}"
                                            >
                                        @else
                                            <div class="cart-no-image">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                     stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                                    <path d="m21 15-5-5L5 21"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </a>

                                    <div class="cart-product-info">
                                        <a
                                            href="{{ !empty($item['product_id']) ? route('buyer.products.show', $item['product_id']) : route('buyer.cart.index') }}"
                                            class="cart-product-name"
                                        >
                                            {{ $item['name'] ?? 'Produk tidak tersedia' }}
                                        </a>

                                        <div class="cart-product-price">
                                            Rp{{ number_format($item['price'], 0, ',', '.') }}
                                        </div>

                                        @if (!$item['available'])
                                            <div class="cart-product-issue">
                                                <span>!</span>
                                                {{ $item['issue'] }}
                                            </div>
                                        @else
                                            <div class="cart-product-available">
                                                <span></span> Produk tersedia
                                            </div>
                                        @endif

                                        <div class="cart-product-actions">
                                            <form
                                                action="{{ route('buyer.cart.update', $item['id']) }}"
                                                method="POST"
                                                class="cart-quantity-form"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <label for="quantity-{{ $item['id'] }}">
                                                    Jumlah
                                                </label>

                                                <input
                                                    id="quantity-{{ $item['id'] }}"
                                                    type="number"
                                                    name="quantity"
                                                    value="{{ $item['quantity'] }}"
                                                    min="1"
                                                    max="99"
                                                    required
                                                >

                                                <button type="submit" class="cart-update-button">
                                                    Perbarui
                                                </button>
                                            </form>

                                            <form
                                                action="{{ route('buyer.cart.destroy', $item['id']) }}"
                                                method="POST"
                                                onsubmit="return confirm('Hapus produk ini dari keranjang?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="cart-remove-button">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="cart-product-subtotal">
                                        <span>Subtotal</span>
                                        <strong>
                                            Rp{{ number_format($item['subtotal'], 0, ',', '.') }}
                                        </strong>
                                    </div>

                                </div>
                            @endforeach

                            <div class="cart-store-total">
                                <span>Subtotal produk tersedia dari toko ini</span>
                                <strong>
                                    Rp{{ number_format($group['subtotal'], 0, ',', '.') }}
                                </strong>
                            </div>

                        </article>
                    @endforeach

                </section>

                <aside class="cart-summary">
                    <div class="cart-summary-heading">
                        <span>RINGKASAN BELANJA</span>
                        <h2>Ringkasan Keranjang</h2>
                    </div>

                    <div class="cart-summary-row">
                        <span>Jumlah toko</span>
                        <strong>{{ count($groups) }}</strong>
                    </div>

                    <div class="cart-summary-row">
                        <span>Status produk</span>

                        <strong class="{{ $hasIssues ? 'cart-status-warning' : 'cart-status-ready' }}">
                            {{ $hasIssues ? 'Perlu diperiksa' : 'Tersedia' }}
                        </strong>
                    </div>

                    <div class="cart-summary-divider"></div>

                    <div class="cart-total-label">Total produk tersedia</div>

                    <div class="cart-total-price">
                        Rp{{ number_format($totalAvailable, 0, ',', '.') }}
                    </div>

                    <div class="cart-selected-box">
                        <div>
                            <span>Produk dipilih</span>
                            <strong id="cartSelectedCountSummary">0</strong>
                        </div>
                        <div>
                            <span>Total terpilih</span>
                            <strong id="cartSelectedTotal">Rp0</strong>
                        </div>
                    </div>

                    <div class="cart-summary-note">
                        <span class="cart-note-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m5 12 5 5L20 7"/>
                            </svg>
                        </span>
                        <p>
                            Ongkir dan biaya admin dihitung saat checkout
                            setelah kamu memilih alamat pengiriman.
                        </p>
                    </div>

                    @if ($hasIssues)
                        <div class="cart-summary-warning">
                            Ada produk yang perlu diperiksa. Pastikan ketersediaan
                            produk sebelum melanjutkan checkout.
                        </div>
                    @else
                        <button
                            type="submit"
                            form="selectedCheckoutForm"
                            class="cart-checkout-button"
                        >
                            Checkout Produk Terpilih
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </button>

                        <p class="cart-pick-hint" id="cartPickHint">Pilih minimal satu produk untuk checkout.</p>
                    @endif

                    <p class="cart-summary-footnote">
                        Setiap penjual akan memiliki transaksi dan pembayaran tersendiri.
                    </p>
                </aside>

            </div>

            {{-- Mengatur "Pilih semua", hitungan produk terpilih, total terpilih, dan status tombol checkout. --}}
            <script>
                (function () {
                    var boxes = Array.prototype.slice.call(
                        document.querySelectorAll('.cart-check input[name="item_ids[]"]:not(:disabled)')
                    );
                    var all = document.getElementById('cartSelectAll');
                    var countEl = document.getElementById('cartSelectedCount');
                    var countSummary = document.getElementById('cartSelectedCountSummary');
                    var totalEl = document.getElementById('cartSelectedTotal');
                    var hint = document.getElementById('cartPickHint');
                    var button = document.querySelector('.cart-checkout-button');

                    function rupiah(n) {
                        return 'Rp' + Math.round(n).toLocaleString('id-ID');
                    }

                    function sync() {
                        var picked = boxes.filter(function (b) { return b.checked; });
                        var sum = picked.reduce(function (s, b) { return s + Number(b.dataset.subtotal || 0); }, 0);

                        countEl.textContent = picked.length + ' produk dipilih';
                        countSummary.textContent = picked.length;
                        totalEl.textContent = rupiah(sum);

                        if (all) {
                            all.checked = boxes.length > 0 && picked.length === boxes.length;
                            all.indeterminate = picked.length > 0 && picked.length < boxes.length;
                        }
                        if (button) button.disabled = picked.length === 0;
                        if (hint) hint.style.display = picked.length === 0 ? 'block' : 'none';
                    }

                    boxes.forEach(function (b) { b.addEventListener('change', sync); });

                    if (all) {
                        all.addEventListener('change', function () {
                            boxes.forEach(function (b) { b.checked = all.checked; });
                            sync();
                        });
                    }

                    sync();
                })();
            </script>
        @endif

    </div>
</div>

@endsection

@push('styles')
<style>
    /* Warna dan font mengikuti variabel --tm-* dari layouts/buyer.blade.php.
       Angka di belakang koma adalah cadangan, jadi halaman ini tetap benar
       walaupun layout lamanya belum diganti. */

    .cart-page {
        --c-red: var(--tm-red, #d6232a);
        --c-red-dark: var(--tm-red-dark, #b31b21);
        --c-red-soft: var(--tm-red-soft, #fdecec);
        --c-red-line: var(--tm-red-line, #f5c6c8);
        --c-ink: var(--tm-ink, #1f2530);
        --c-muted: var(--tm-muted, #6b7280);
        --c-line: var(--tm-line, #e8e9ed);
        --c-soft: var(--tm-bg-soft, #f7f7f8);
        --c-font: var(--tm-font, 'Plus Jakarta Sans', system-ui, sans-serif);
        --c-serif: var(--tm-serif, 'Lora', Georgia, serif);

        min-height: 75vh;
        padding: 34px 24px 60px;
        background: #fff;
        color: var(--c-ink);
        font-family: var(--c-font);
    }

    .cart-page *,
    .cart-page *::before,
    .cart-page *::after {
        box-sizing: border-box;
    }

    .cart-container {
        width: 100%;
        max-width: 1240px;
        margin: 0 auto;
    }

    /* ---------- judul halaman ---------- */

    .cart-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 26px;
        padding-bottom: 22px;
        border-bottom: 1px solid var(--c-line);
    }

    .cart-eyebrow {
        color: var(--c-red);
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 1.4px;
    }

    .cart-heading h1 {
        margin: 8px 0 6px;
        color: var(--c-ink);
        font-family: var(--c-serif);
        font-size: clamp(26px, 3vw, 32px);
        font-weight: 700;
        line-height: 1.2;
    }

    .cart-heading p {
        margin: 0;
        color: var(--c-muted);
        font-size: 14px;
        line-height: 1.6;
    }

    .cart-back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 15px;
        border: 1.5px solid var(--c-line);
        border-radius: 10px;
        color: var(--c-ink);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: border-color .2s ease, background .2s ease, color .2s ease;
    }

    .cart-back-link svg {
        width: 16px;
        height: 16px;
    }

    .cart-back-link:hover {
        border-color: var(--c-red);
        background: var(--c-red-soft);
        color: var(--c-red);
    }

    /* ---------- pesan ---------- */

    .cart-alert {
        margin-bottom: 18px;
        padding: 13px 16px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.6;
    }

    .cart-alert-success {
        border: 1px solid #bbebce;
        background: #effbf3;
        color: #15703a;
    }

    .cart-alert-error {
        border: 1px solid var(--c-red-line);
        background: var(--c-red-soft);
        color: #a32a1b;
    }

    /* ---------- tata letak dua kolom ---------- */

    .cart-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 350px;
        align-items: start;
        gap: 24px;
    }

    .cart-items {
        display: flex;
        flex-direction: column;
        gap: 16px;
        min-width: 0;
    }

    .cart-store-card,
    .cart-summary,
    .cart-empty {
        border: 1px solid var(--c-line);
        border-radius: 14px;
        background: #fff;
    }

    /* ---------- bilah pilih semua ---------- */

    .cart-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 18px;
        border: 1px solid var(--c-line);
        border-radius: 12px;
        background: var(--c-soft);
    }

    .cart-select-all {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        color: var(--c-ink);
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
    }

    .cart-select-all input,
    .cart-check input {
        width: 20px;
        height: 20px;
        margin: 0;
        accent-color: var(--c-red);
        cursor: pointer;
    }

    .cart-select-all input:disabled,
    .cart-check input:disabled {
        cursor: not-allowed;
    }

    .cart-toolbar-count {
        color: var(--c-muted);
        font-size: 13px;
        font-weight: 600;
    }

    /* ---------- kartu toko ---------- */

    .cart-store-card {
        padding: 6px 22px 20px;
    }

    .cart-store-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 0;
        border-bottom: 1px solid var(--c-line);
    }

    .cart-store-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 11px;
        background: var(--c-red-soft);
        color: var(--c-red);
    }

    .cart-store-icon svg {
        width: 21px;
        height: 21px;
    }

    .cart-store-info {
        display: flex;
        flex: 1;
        min-width: 0;
        flex-direction: column;
        gap: 3px;
    }

    .cart-store-info strong {
        overflow: hidden;
        color: var(--c-ink);
        font-size: 14.5px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .cart-store-info span {
        color: var(--c-muted);
        font-size: 12.5px;
    }

    .cart-store-badge {
        padding: 4px 11px;
        border: 1px solid var(--c-red-line);
        border-radius: 20px;
        background: var(--c-red-soft);
        color: var(--c-red-dark);
        font-size: 11.5px;
        font-weight: 700;
    }

    /* ---------- baris produk: [centang] [gambar] [info] [subtotal] ---------- */

    .cart-product {
        display: grid;
        grid-template-columns: 24px 96px minmax(0, 1fr) auto;
        align-items: start;
        gap: 16px;
        padding: 20px 0;
        border-bottom: 1px solid var(--c-line);
    }

    .cart-check {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 96px;
        margin: 0;
    }

    .cart-product-image {
        display: block;
        width: 96px;
        height: 96px;
        overflow: hidden;
        border: 1px solid var(--c-line);
        border-radius: 10px;
        background: var(--c-soft);
        text-decoration: none;
    }

    .cart-product-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .25s ease;
    }

    .cart-product-image:hover img {
        transform: scale(1.05);
    }

    .cart-no-image {
        display: grid;
        width: 100%;
        height: 100%;
        place-items: center;
        color: #b8bbc4;
    }

    .cart-no-image svg {
        width: 34px;
        height: 34px;
    }

    .cart-product-info {
        min-width: 0;
    }

    .cart-product-name {
        display: -webkit-box;
        overflow: hidden;
        color: var(--c-ink);
        font-size: 14.5px;
        font-weight: 700;
        line-height: 1.5;
        text-decoration: none;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .cart-product-name:hover {
        color: var(--c-red);
    }

    .cart-product-price {
        margin-top: 5px;
        color: var(--c-red);
        font-size: 15px;
        font-weight: 800;
    }

    .cart-product-available,
    .cart-product-issue {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-top: 8px;
        font-size: 12.5px;
        font-weight: 600;
    }

    .cart-product-available {
        color: #168044;
    }

    .cart-product-available span {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #16a34a;
    }

    .cart-product-issue {
        color: #92400e;
        line-height: 1.5;
    }

    .cart-product-issue span {
        display: grid;
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 50%;
        background: #fef3c7;
        font-size: 11px;
        font-weight: 800;
    }

    /* produk yang tidak bisa dibeli dibuat pucat supaya jelas berbeda */
    .cart-product.is-unavailable .cart-product-image img {
        opacity: .5;
        filter: grayscale(1);
    }

    .cart-product.is-unavailable .cart-product-name,
    .cart-product.is-unavailable .cart-product-price {
        color: var(--c-muted);
    }

    .cart-product-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px 16px;
        margin-top: 14px;
    }

    .cart-product-actions form {
        margin: 0;
    }

    .cart-quantity-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .cart-quantity-form label {
        color: var(--c-muted);
        font-size: 12.5px;
    }

    .cart-quantity-form input {
        width: 64px;
        height: 36px;
        padding: 5px 9px;
        border: 1.5px solid var(--c-line);
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: var(--c-ink);
        font: inherit;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
    }

    .cart-quantity-form input:focus {
        border-color: var(--c-red);
        box-shadow: 0 0 0 3px var(--c-red-soft);
    }

    .cart-update-button,
    .cart-remove-button {
        padding: 7px 4px;
        border: 0;
        background: transparent;
        font: inherit;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
    }

    .cart-update-button {
        color: var(--c-red);
    }

    .cart-remove-button {
        color: var(--c-muted);
    }

    .cart-update-button:hover {
        color: var(--c-red-dark);
        text-decoration: underline;
    }

    .cart-remove-button:hover {
        color: var(--c-red);
        text-decoration: underline;
    }

    .cart-product-subtotal {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 5px;
        padding-top: 2px;
        white-space: nowrap;
    }

    .cart-product-subtotal span {
        color: var(--c-muted);
        font-size: 12px;
    }

    .cart-product-subtotal strong {
        color: var(--c-ink);
        font-size: 14.5px;
        font-weight: 800;
    }

    .cart-store-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 16px;
        padding: 13px 15px;
        border-radius: 10px;
        background: var(--c-soft);
    }

    .cart-store-total span {
        color: var(--c-muted);
        font-size: 12.5px;
    }

    .cart-store-total strong {
        color: var(--c-ink);
        font-size: 14.5px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* ---------- ringkasan ---------- */

    .cart-summary {
        position: sticky;
        top: 96px;
        padding: 24px;
    }

    .cart-summary-heading {
        margin-bottom: 20px;
    }

    .cart-summary-heading > span {
        color: var(--c-red);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.2px;
    }

    .cart-summary-heading h2 {
        margin: 6px 0 0;
        color: var(--c-ink);
        font-family: var(--c-serif);
        font-size: 19px;
        font-weight: 700;
    }

    .cart-summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
        font-size: 13.5px;
    }

    .cart-summary-row > span {
        color: var(--c-muted);
    }

    .cart-summary-row strong {
        color: var(--c-ink);
        font-size: 13.5px;
    }

    .cart-status-ready {
        color: #168044 !important;
    }

    .cart-status-warning {
        color: #b45309 !important;
    }

    .cart-summary-divider {
        height: 1px;
        margin: 18px 0;
        background: var(--c-line);
    }

    .cart-total-label {
        color: var(--c-muted);
        font-size: 13px;
    }

    .cart-total-price {
        margin-top: 6px;
        color: var(--c-red);
        font-size: clamp(25px, 3vw, 29px);
        font-weight: 800;
        letter-spacing: -.5px;
        overflow-wrap: anywhere;
    }

    .cart-selected-box {
        margin-top: 16px;
        padding: 13px 15px;
        border-radius: 10px;
        background: var(--c-soft);
    }

    .cart-selected-box > div {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        font-size: 13px;
    }

    .cart-selected-box > div + div {
        margin-top: 9px;
    }

    .cart-selected-box span {
        color: var(--c-muted);
    }

    .cart-selected-box strong {
        color: var(--c-ink);
        font-weight: 800;
    }

    .cart-summary-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 16px;
        padding: 13px;
        border: 1px solid var(--c-red-line);
        border-radius: 10px;
        background: var(--c-red-soft);
    }

    .cart-note-icon {
        display: grid;
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 50%;
        background: var(--c-red);
        color: #fff;
    }

    .cart-note-icon svg {
        width: 11px;
        height: 11px;
    }

    .cart-summary-note p {
        margin: 0;
        color: #7f2a2f;
        font-size: 12.5px;
        line-height: 1.6;
    }

    .cart-checkout-button,
    .cart-primary-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        margin-top: 18px;
        padding: 14px 16px;
        border: 0;
        border-radius: 10px;
        background: var(--c-red);
        color: #fff !important;
        font: inherit;
        font-size: 14px;
        font-weight: 800;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s ease, transform .2s ease;
    }

    .cart-checkout-button svg {
        width: 18px;
        height: 18px;
    }

    .cart-checkout-button:hover:not(:disabled),
    .cart-primary-button:hover {
        transform: translateY(-1px);
        background: var(--c-red-dark);
    }

    .cart-checkout-button:disabled {
        background: #e5e7eb;
        color: #9ca3af !important;
        cursor: not-allowed;
    }

    .cart-pick-hint {
        margin: 9px 0 0;
        color: var(--c-muted);
        font-size: 12px;
        text-align: center;
    }

    .cart-summary-warning {
        margin-top: 16px;
        padding: 13px;
        border: 1px solid #f5dfaa;
        border-radius: 10px;
        background: #fffbeb;
        color: #92400e;
        font-size: 12.5px;
        line-height: 1.6;
    }

    .cart-summary-footnote {
        margin: 14px 0 0;
        color: var(--c-muted);
        font-size: 12px;
        line-height: 1.6;
        text-align: center;
    }

    /* ---------- keranjang kosong ---------- */

    .cart-empty {
        padding: 70px 20px;
        text-align: center;
    }

    .cart-empty-icon {
        display: grid;
        width: 76px;
        height: 76px;
        margin: 0 auto;
        place-items: center;
        border-radius: 50%;
        background: var(--c-red-soft);
        color: var(--c-red);
    }

    .cart-empty-icon svg {
        width: 36px;
        height: 36px;
    }

    .cart-empty h2 {
        margin: 20px 0 8px;
        color: var(--c-ink);
        font-family: var(--c-serif);
        font-size: 22px;
    }

    .cart-empty p {
        margin: 0;
        color: var(--c-muted);
        font-size: 14px;
    }

    .cart-primary-button {
        width: auto;
        max-width: 200px;
        margin: 24px auto 0;
    }

    /* ---------- responsif ---------- */

    @media (max-width: 900px) {
        .cart-layout {
            grid-template-columns: minmax(0, 1fr) 310px;
            gap: 16px;
        }

        .cart-store-card {
            padding: 4px 16px 16px;
        }

        .cart-summary {
            padding: 18px;
        }

        .cart-product {
            grid-template-columns: 22px 80px minmax(0, 1fr);
            gap: 12px;
        }

        .cart-check {
            height: 80px;
        }

        .cart-product-image {
            width: 80px;
            height: 80px;
        }

        .cart-product-subtotal {
            grid-column: 2 / -1;
            flex-direction: row;
            align-items: baseline;
            gap: 8px;
        }
    }

    @media (max-width: 700px) {
        .cart-page {
            padding: 24px 15px 44px;
        }

        .cart-layout {
            grid-template-columns: 1fr;
        }

        .cart-summary {
            position: static;
        }
    }

    @media (max-width: 480px) {
        .cart-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 14px;
        }

        .cart-toolbar {
            padding: 12px 14px;
        }

        .cart-product {
            grid-template-columns: 20px 68px minmax(0, 1fr);
            gap: 10px;
        }

        .cart-check {
            height: 68px;
        }

        .cart-product-image {
            width: 68px;
            height: 68px;
        }

        .cart-product-name {
            font-size: 13.5px;
        }

        .cart-store-total {
            align-items: flex-start;
        }

        .cart-store-total span {
            max-width: 62%;
            line-height: 1.5;
        }
    }
</style>
@endpush