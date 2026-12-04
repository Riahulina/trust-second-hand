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
                                    <div>
                                        <strong>{{ $item->product->name }}</strong>
                                        <span>
                                            {{ $item->quantity }} ×
                                            Rp{{ number_format($item->product->price, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <strong>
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
                    <h2>Ringkasan Pembayaran</h2>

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
    --tm-primary: #be123c;       /* Merah utama selaras dengan TrustMarket */
    --tm-primary-hover: #9f1239; /* Merah lebih gelap saat hover */

    max-width: 1200px;
    margin: auto;
    padding: 38px 24px 55px;
}
.checkout-heading { margin-bottom: 25px; }
.checkout-eyebrow {
    color: var(--tm-primary);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}
.checkout-heading h1 {
    margin: 7px 0;
    font-size: 28px;
    font-weight: 800;
}
.checkout-heading p { color: #64748b; font-size: 13px; }
.checkout-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 340px;
    gap: 22px;
    align-items: start;
}
.checkout-main { display: flex; flex-direction: column; gap: 17px; }
.checkout-card, .checkout-summary {
    padding: 22px;
    background: white;
    border: 1px solid var(--tm-border);
    border-radius: 14px;
    box-shadow: var(--tm-shadow);
}
.checkout-section-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 17px;
    border-bottom: 1px solid var(--tm-border);
}
.checkout-section-heading > span { font-size: 23px; }
.checkout-section-heading h2, .checkout-summary h2 {
    margin: 0;
    font-size: 15px;
    font-weight: 800;
}
.checkout-section-heading p {
    margin: 4px 0 0;
    color: #64748b;
    font-size: 11px;
}
.handover-info {
    margin-top: 15px;
    padding: 14px;
    border-radius: 10px;
    background: #fff1f3;
    color: #75404c;
    font-size: 12px;
    line-height: 1.8;
}
.checkout-product {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 16px 0;
    border-bottom: 1px solid var(--tm-border);
}
.checkout-product div { display: flex; flex-direction: column; gap: 6px; }
.checkout-product strong { font-size: 12px; }
.checkout-product span { color: #64748b; font-size: 11px; }
.checkout-store-total {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding-top: 15px;
    font-size: 12px;
}
.checkout-summary { position: sticky; top: 20px; }
.checkout-summary-store {
    display: grid;
    gap: 11px;
    padding: 17px 0;
    border-bottom: 1px solid var(--tm-border);
}
.checkout-summary-store > strong { font-size: 11px; }
.checkout-summary-store div, .checkout-summary-total {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    font-size: 11px;
}
.checkout-summary-store div span:first-child { color: #64748b; }
.checkout-summary-total {
    flex-direction: column;
    margin-top: 18px;
}
.checkout-summary-total span { color: #64748b; }
.checkout-summary-total strong {
    color: var(--tm-primary);
    font-size: 23px;
}
.checkout-submit {
    width: 100%;
    margin-top: 20px;
    padding: 13px;
    border: 0;
    border-radius: 9px;
    background: var(--tm-primary);
    color: white;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: background-color 0.2s ease;
}
.checkout-submit:hover {
    background: var(--tm-primary-hover);
}
.checkout-note {
    margin: 12px 0 0;
    color: #64748b;
    font-size: 10px;
    line-height: 1.7;
}
.checkout-alert {
    padding: 13px;
    margin-bottom: 18px;
    border-radius: 9px;
    background: #fee2e2;
    color: #991b1b;
    font-size: 12px;
}
@media (max-width: 850px) {
    .checkout-layout { grid-template-columns: 1fr; }
    .checkout-summary { position: static; }
}
@media (max-width: 600px) {
    .checkout-container { padding: 25px 15px; }
    .checkout-card, .checkout-summary { padding: 16px; }
}
</style>
@endpush