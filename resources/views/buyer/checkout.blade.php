@extends('layouts.buyer')

@section('title', 'Checkout')

@section('buyer-content')
<main class="checkout-container">
    <div class="mb-4">
        <a href="{{ route('buyer.cart.index') }}"
           class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-pink-100 bg-white text-[#be405b] shadow-sm transition hover:bg-pink-50"
           title="Kembali"
           aria-label="Kembali">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5"/>
                <path d="m12 19-7-7 7-7"/>
            </svg>
        </a>
    </div>

    <div class="checkout-heading">
        <span class="checkout-eyebrow">LANGKAH PEMESANAN</span>
        <h1>Checkout</h1>
        <p>Periksa kembali produk dan rincian pembayaran sebelum membuat pesanan.</p>
    </div>

    @if ($errors->any())
        <div class="checkout-alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('buyer.checkout.store') }}" method="POST">
        @csrf

        <div class="checkout-layout">
            <div class="checkout-main">

                <section class="checkout-card handover-card">
                    <div class="checkout-section-heading">
                        <span>🤝</span>
                        <div>
                            <h2>Informasi Penyerahan Barang</h2>
                            <p>Pengaturan penyerahan barang dilakukan langsung oleh pembeli dan penjual.</p>
                        </div>
                    </div>

                    <div class="handover-info">
                        Marketplace tidak mengatur jasa pengiriman, kurir, maupun biaya ongkir.
                        Setelah pembayaran dikonfirmasi, penjual akan memproses pesanan.
                        Pembeli dan penjual dapat berkoordinasi secara langsung mengenai
                        cara penyerahan barang.
                    </div>
                </section>

                @foreach ($checkoutGroups as $group)
                    <section class="checkout-card">
                        <div class="checkout-section-heading">
                            <span>🛍️</span>
                            <div>
                                <h2>{{ $group['seller']->store_name ?? 'Toko Penjual' }}</h2>
                                <p>{{ $group['items']->count() }} produk</p>
                            </div>
                        </div>

                        @foreach ($group['items'] as $item)
                            <div class="checkout-product">
                                <div class="checkout-product-info">
                                    <strong>{{ $item->product->name }}</strong>
                                    <span>
                                        {{ $item->quantity }} ×
                                        Rp{{ number_format($item->product->price, 0, ',', '.') }}
                                    </span>
                                </div>

                                <strong class="checkout-product-price">
                                    Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                </strong>
                            </div>
                        @endforeach

                        <div class="checkout-store-total">
                            <span>Total pesanan toko ini</span>
                            <strong>
                                Rp{{ number_format($group['total'], 0, ',', '.') }}
                            </strong>
                        </div>
                    </section>
                @endforeach
            </div>

            <aside class="checkout-summary">
                <div class="summary-heading">
                    <span>RINGKASAN</span>
                    <h2>Ringkasan Pembayaran</h2>
                </div>

                @foreach ($checkoutGroups as $index => $group)
                    <div class="checkout-summary-store">
                        <strong>Toko {{ $index + 1 }}</strong>

                        <div>
                            <span>Subtotal produk</span>
                            <span>Rp{{ number_format($group['subtotal'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach

                <div class="checkout-summary-total">
                    <span>Total seluruh pesanan</span>
                    <strong>Rp{{ number_format($grandTotal, 0, ',', '.') }}</strong>
                </div>

                <button type="submit" class="checkout-submit">
                    Buat Pesanan
                    <span>→</span>
                </button>

                <p class="checkout-note">
                    Tidak ada ongkir maupun biaya admin tambahan.
                    Total pembayaran hanya berdasarkan harga produk.
                    Setiap penjual memiliki transaksi dan pembayaran tersendiri.
                </p>
            </aside>
        </div>
    </form>
</main>
@endsection

@push('styles')
<style>
.checkout-container {
    width: 100%;
    max-width: 1160px;
    margin: 0 auto;
    padding: 30px 24px 48px;
    color: #3f2630;
}

.checkout-heading {
    margin-bottom: 23px;
}

.checkout-eyebrow {
    display: inline-block;
    color: #be405b !important;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
}

.checkout-heading h1 {
    margin: 7px 0 5px;
    color: #3f2630;
    font-size: 27px;
    font-weight: 800;
    letter-spacing: -.6px;
}

.checkout-heading p {
    margin: 0;
    color: #8b737a;
    font-size: 12px;
    line-height: 1.7;
}

.checkout-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 325px;
    gap: 20px;
    align-items: start;
}

.checkout-main {
    display: flex;
    flex-direction: column;
    gap: 15px;
    min-width: 0;
}

.checkout-card,
.checkout-summary {
    padding: 20px;
    background: #fff;
    border: 1px solid #f3dce1;
    border-radius: 13px;
    box-shadow: 0 4px 16px rgba(190, 64, 91, .055);
}

.checkout-section-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 15px;
    border-bottom: 1px solid #f6e8eb;
}

.checkout-section-heading > span {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 39px;
    height: 39px;
    flex-shrink: 0;
    border-radius: 10px;
    background: #fff1f3;
    font-size: 19px;
}

.checkout-section-heading h2 {
    margin: 0;
    color: #3f2630;
    font-size: 14px;
    font-weight: 800;
}

.checkout-section-heading p {
    margin: 4px 0 0;
    color: #927d83;
    font-size: 11px;
    line-height: 1.6;
}

.handover-info {
    margin-top: 14px;
    padding: 13px 15px;
    border: 1px solid #f8dce2;
    border-radius: 9px;
    background: #fff8f8;
    color: #79515d;
    font-size: 11px;
    line-height: 1.8;
}

.checkout-product {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid #f6e8eb;
}

.checkout-product-info {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}

.checkout-product-info strong {
    color: #49343b;
    font-size: 12px;
    font-weight: 700;
}

.checkout-product-info span {
    color: #927d83;
    font-size: 11px;
}

.checkout-product-price {
    flex-shrink: 0;
    color: #49343b;
    font-size: 12px;
    font-weight: 800;
}

.checkout-store-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding-top: 14px;
    color: #79515d;
    font-size: 11px;
}

.checkout-store-total strong {
    color: #be405b !important;
    font-size: 12px;
    font-weight: 800;
}

.checkout-summary {
    position: sticky;
    top: 20px;
}

.summary-heading {
    padding-bottom: 15px;
    border-bottom: 1px solid #f6e8eb;
}

.summary-heading > span {
    color: #be405b !important;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

.checkout-summary h2 {
    margin: 5px 0 0;
    color: #3f2630;
    font-size: 15px;
    font-weight: 800;
}

.checkout-summary-store {
    display: grid;
    gap: 11px;
    padding: 15px 0;
    border-bottom: 1px solid #f6e8eb;
}

.checkout-summary-store > strong {
    color: #49343b;
    font-size: 11px;
    font-weight: 700;
}

.checkout-summary-store div {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    font-size: 11px;
}

.checkout-summary-store div span:first-child {
    color: #927d83;
}

.checkout-summary-store div span:last-child {
    color: #49343b;
    font-weight: 600;
}

.checkout-summary-total {
    display: flex;
    flex-direction: column;
    gap: 7px;
    margin-top: 17px;
}

.checkout-summary-total span {
    color: #927d83;
    font-size: 11px;
}

.checkout-summary-total strong {
    color: #be405b !important;
    font-size: 22px;
    font-weight: 800;
    letter-spacing: -.4px;
}

.checkout-submit {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 9px;
    width: 100%;
    margin-top: 19px;
    padding: 12px 15px;
    border: none;
    border-radius: 9px;
    background: #be405b !important;
    color: #fff;
    font-family: inherit;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: background .2s ease, transform .2s ease;
}

.checkout-submit:hover {
    background: #a9344e;
    transform: translateY(-1px);
}

.checkout-submit span {
    font-size: 16px;
}

.checkout-note {
    margin: 12px 0 0;
    color: #927d83;
    font-size: 10px;
    line-height: 1.8;
}

.checkout-alert {
    padding: 12px 15px;
    margin-bottom: 17px;
    border: 1px solid #f3cbd3;
    border-radius: 9px;
    background: #fff1f3;
    color: #a3344d;
    font-size: 11px;
    line-height: 1.8;
}

@media (max-width: 850px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }

    .checkout-summary {
        position: static;
    }
}

@media (max-width: 600px) {
    .checkout-container {
        padding: 23px 14px 35px;
    }

    .checkout-heading h1 {
        font-size: 24px;
    }

    .checkout-card,
    .checkout-summary {
        padding: 15px;
    }

    .checkout-product {
        gap: 9px;
    }

    .checkout-product-price {
        font-size: 11px;
    }

    .checkout-summary-total strong {
        font-size: 20px;
    }
}
</style>
@endpush