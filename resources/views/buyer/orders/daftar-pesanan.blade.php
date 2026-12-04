@extends('layouts.buyer')

@section('title', 'Pesanan Saya')

@section('buyer-content')

@php
    $statusLabels = [
        'pending_payment' => 'Menunggu Pembayaran',
        'paid' => 'Pembayaran Berhasil',
        'processing' => 'Sedang Diproses',
        'shipped' => 'Sedang Dikirim',
        'delivered' => 'Barang Diterima',
        'completed' => 'Pesanan Selesai',
        'cancelled' => 'Dibatalkan',
        'refund_requested' => 'Pengajuan Refund',
        'refunded' => 'Dana Dikembalikan',
    ];

    $statusColors = [
        'pending_payment' => ['#FFF3D6', '#9A6700'],
        'paid' => ['#E5F1FF', '#1D5FA7'],
        'processing' => ['#E5F1FF', '#1D5FA7'],
        'shipped' => ['#F0EAFE', '#7042B5'],
        'delivered' => ['#E8F7EE', '#187443'],
        'completed' => ['#E8F7EE', '#187443'],
        'cancelled' => ['#FDECEC', '#B4232B'],
        'refund_requested' => ['#FFF3D6', '#9A6700'],
        'refunded' => ['#FDECEC', '#B4232B'],
    ];
@endphp

<style>
.orders-page {
    max-width: 1050px;
    margin: 0 auto;
    padding: 26px 22px 48px;
    color: #29232A;
    font-family: 'Plus Jakarta Sans', sans-serif;
}
.orders-heading {
    margin-bottom: 22px;
}
.orders-heading-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}
.orders-back-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    padding: 9px 16px;
    border: 1px solid #D6232A;
    border-radius: 999px;
    background: transparent;
    color: #D6232A;
    font-size: .82rem;
    font-weight: 700;
    text-decoration: none;
    transition: background .2s ease, color .2s ease;
}
.orders-back-link:hover,
.orders-back-link:active {
    background: #D6232A;
    color: #fff;
}
.orders-heading h1 {
    font-size: 1.45rem;
    font-weight: 800;
    color: #29232A;
}
.orders-heading p {
    margin-top: 5px;
    font-size: .83rem;
    color: #77717A;
}
.orders-tabs {
    display: flex;
    gap: 7px;
    overflow-x: auto;
    padding: 3px 2px 12px;
    margin-bottom: 15px;
    scrollbar-width: thin;
}
.orders-tab {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    flex-shrink: 0;
    padding: 9px 13px;
    border: 1px solid #EAE5E8;
    border-radius: 9px;
    background: #fff;
    color: #655D64;
    font-size: .76rem;
    font-weight: 700;
    text-decoration: none;
}
.orders-tab span {
    min-width: 19px;
    padding: 2px 5px;
    border-radius: 20px;
    background: #F4F0F2;
    text-align: center;
    font-size: .68rem;
}
.orders-tab.active {
    border-color: #D6232A;
    background: #D6232A;
    color: #fff;
}
.orders-tab.active span {
    background: rgba(255,255,255,.2);
    color: #fff;
}
.order-card {
    margin-bottom: 12px;
    padding: 16px 18px;
    border: 1px solid #ECE7E9;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 3px 12px rgba(40,20,30,.025);
}
.order-top, .order-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.order-invoice {
    font-size: .78rem;
    font-weight: 800;
    color: #383039;
}
.order-date {
    margin-top: 4px;
    font-size: .7rem;
    color: #89818A;
}
.order-status {
    display: inline-flex;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: .67rem;
    font-weight: 800;
    white-space: nowrap;
}
.order-divider {
    height: 1px;
    margin: 13px 0;
    background: #F0ECEE;
}
.order-products {
    display: flex;
    flex-direction: column;
    gap: 7px;
}
.order-product {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    font-size: .78rem;
}
.order-product-name {
    color: #4D454D;
    font-weight: 600;
}
.order-product-qty {
    color: #89818A;
    white-space: nowrap;
}
.order-bottom {
    margin-top: 14px;
}
.order-total small {
    display: block;
    margin-bottom: 3px;
    color: #89818A;
    font-size: .68rem;
}
.order-total strong {
    color: #D6232A;
    font-size: .95rem;
    font-weight: 800;
}
.order-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 13px;
    border: 1px solid #D6232A;
    border-radius: 8px;
    color: #D6232A;
    background: #fff;
    font-size: .72rem;
    font-weight: 800;
    text-decoration: none;
}
.order-action:hover {
    color: #fff;
    background: #D6232A;
}
.orders-empty {
    padding: 42px 20px;
    border: 1px dashed #E5DDE1;
    border-radius: 12px;
    background: #fff;
    text-align: center;
}
.orders-empty h3 {
    font-size: .95rem;
    font-weight: 800;
    color: #383039;
}
.orders-empty p {
    margin-top: 6px;
    font-size: .78rem;
    color: #89818A;
}
.orders-empty a {
    display: inline-block;
    margin-top: 15px;
    padding: 9px 15px;
    border-radius: 8px;
    color: #fff;
    background: #D6232A;
    font-size: .75rem;
    font-weight: 700;
    text-decoration: none;
}
@media (max-width: 600px) {
    .orders-page { padding: 20px 13px 35px; }
    .order-card { padding: 13px; }
    .order-top { align-items: flex-start; }
    .order-status { font-size: .61rem; }
}
</style>

<div class="orders-page">
    <div class="orders-heading">
        <div class="orders-heading-row">
            <h1>Pesanan Saya</h1>
            <a href="{{ route('buyer.home') }}" class="orders-back-link">&larr; Kembali ke Beranda</a>
        </div>
        <p>Pantau pembayaran dan perkembangan pesananmu di sini.</p>
    </div>

    <nav class="orders-tabs">
        @foreach($tabs as $key => $label)
            <a
                href="{{ route('buyer.orders.index', ['status' => $key]) }}"
                class="orders-tab {{ $activeTab === $key ? 'active' : '' }}"
            >
                {{ $label }}
                <span>{{ $counts[$key] ?? 0 }}</span>
            </a>
        @endforeach
    </nav>

    @forelse($orders as $order)
        @php
            $status = $order->status;
            $statusLabel = $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status));
            $statusColor = $statusColors[$status] ?? ['#F4F0F2', '#655D64'];
        @endphp

        <article class="order-card">

            <div class="order-top">
                <div>
                    <div class="order-invoice">{{ $order->invoice_number }}</div>
                    <div class="order-date">
                        {{ optional($order->ordered_at ?? $order->created_at)->format('d M Y, H:i') }}
                    </div>
                </div>

                <span
                    class="order-status"
                    style="background: {{ $statusColor[0] }}; color: {{ $statusColor[1] }};"
                >
                    {{ $statusLabel }}
                </span>
            </div>

            <div class="order-divider"></div>

            <div class="order-products">
                @foreach($order->details->take(2) as $detail)
                    <div class="order-product">
                        <span class="order-product-name">
                            {{ $detail->product_name }}
                        </span>
                        <span class="order-product-qty">
                            {{ $detail->quantity }} barang
                        </span>
                    </div>
                @endforeach

                @if($order->details->count() > 2)
                    <div class="order-date">
                        + {{ $order->details->count() - 2 }} produk lainnya
                    </div>
                @endif
            </div>

            <div class="order-bottom">
                <div class="order-total">
                    <small>Total transaksi</small>
                    <strong>
                        Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                    </strong>
                </div>

                @if($status === 'pending_payment')
                    <a
                        href="{{ route('buyer.payment.show', ['transaction' => $order->id]) }}"
                        class="order-action"
                    >
                        Lanjutkan Pembayaran
                    </a>
                @elseif($status === 'shipped')
                    <form
                        method="POST"
                        action="{{ route('buyer.orders.receive', $order->id) }}"
                        onsubmit="return confirm('Pastikan barang sudah benar-benar kamu terima. Lanjutkan konfirmasi?')"
                    >
                        @csrf
                        <button type="submit" class="order-action">
                            Konfirmasi Barang Diterima
                        </button>
                    </form>
                @endif
            </div>

        </article>
    @empty
        <div class="orders-empty">
            <h3>Belum Ada Pesanan</h3>
            <p>Pesanan yang sesuai dengan kategori ini akan muncul di sini.</p>
            <a href="{{ route('buyer.home') }}">Mulai Belanja</a>
        </div>
    @endforelse

    @if($orders->hasPages())
        <div style="margin-top: 18px;">
            {{ $orders->links() }}
        </div>
    @endif

</div>

@endsection