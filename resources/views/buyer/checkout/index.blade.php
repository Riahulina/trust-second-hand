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

                    <section class="checkout-card">
                        <div class="checkout-section-heading">
                            <span>📍</span>
                            <div>
                                <h2>Alamat Pengiriman</h2>
                                <p>Ongkir dihitung dari berat barang dan jarak antara kota toko dan alamatmu.</p>
                            </div>
                        </div>

                        @if ($addresses->isNotEmpty())
                            <div class="address-picker">
                                <label for="address_select">Kirim ke alamat</label>
                                <select id="address_select"
                                        onchange="window.location='{{ route('buyer.checkout.index') }}?address_id=' + this.value">
                                    @foreach ($addresses as $addr)
                                        <option value="{{ $addr->id }}" @selected($address && $address->id === $addr->id)>
                                            {{ $addr->label }} - {{ $addr->recipient_name }}, {{ $addr->city }}, {{ $addr->province }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="address_id" value="{{ $address->id }}">
                            </div>

                            <div class="address-detail">
                                <strong>{{ $address->recipient_name }}</strong> ({{ $address->phone }})<br>
                                {{ $address->full_address }}, Kec. {{ $address->district }},
                                {{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}
                            </div>
                        @else
                            <div class="handover-info">
                                Kamu belum punya alamat pengiriman. Tambahkan alamat di bawah untuk melanjutkan checkout.
                            </div>
                        @endif

                        <details class="address-new" @if ($addresses->isEmpty() || $errors->has('label') || $errors->has('recipient_name') || $errors->has('province') || $errors->has('full_address')) open @endif>
                            <summary>+ Tambah alamat baru</summary>

                            <div class="address-grid">
                                <div>
                                    <label>Label (Rumah, Kantor)</label>
                                    <input form="new-address-form" type="text" name="label" value="{{ old('label') }}" required maxlength="50">
                                </div>
                                <div>
                                    <label>Nama penerima</label>
                                    <input form="new-address-form" type="text" name="recipient_name" value="{{ old('recipient_name') }}" required>
                                </div>
                                <div>
                                    <label>Telepon</label>
                                    <input form="new-address-form" type="text" name="phone" value="{{ old('phone') }}" required placeholder="081234567890">
                                </div>
                                <div>
                                    <label>Provinsi</label>
                                    <select form="new-address-form" name="province" required>
                                        <option value="">Pilih provinsi</option>
                                        @foreach (array_keys(config('provinces')) as $prov)
                                            <option value="{{ $prov }}" @selected(old('province') === $prov)>{{ $prov }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label>Kota/Kabupaten</label>
                                    <input form="new-address-form" type="text" name="city" value="{{ old('city') }}" required placeholder="Contoh: Medan">
                                </div>
                                <div>
                                    <label>Kecamatan</label>
                                    <input form="new-address-form" type="text" name="district" value="{{ old('district') }}" required>
                                </div>
                                <div>
                                    <label>Kode pos</label>
                                    <input form="new-address-form" type="text" name="postal_code" value="{{ old('postal_code') }}" required maxlength="5" inputmode="numeric">
                                </div>
                                <div class="address-full">
                                    <label>Alamat lengkap</label>
                                    <textarea form="new-address-form" name="full_address" rows="2" required minlength="10">{{ old('full_address') }}</textarea>
                                </div>
                            </div>

                            <button type="submit" form="new-address-form" class="address-save">Simpan alamat</button>
                        </details>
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

                            <div class="checkout-fee-row">
                                <span>Subtotal produk</span>
                                <span>Rp{{ number_format($group['subtotal'], 0, ',', '.') }}</span>
                            </div>
                            <div class="checkout-fee-row">
                                <span>
                                    Ongkir
                                    ({{ \App\Services\ShippingCalculator::zoneLabel($group['shipping']['zone']) }},
                                    {{ $group['shipping']['billable_kg'] }} kg)
                                </span>
                                <span>Rp{{ number_format($group['shipping_cost'], 0, ',', '.') }}</span>
                            </div>
                            <div class="checkout-fee-row">
                                <span>Biaya admin</span>
                                <span>Rp{{ number_format($group['admin_fee'], 0, ',', '.') }}</span>
                            </div>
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
                            <div>
                                <span>Ongkir</span>
                                <span>Rp{{ number_format($group['shipping_cost'], 0, ',', '.') }}</span>
                            </div>
                            <div>
                                <span>Biaya admin</span>
                                <span>Rp{{ number_format($group['admin_fee'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach

                    <div class="checkout-summary-total">
                        <span>Total seluruh pesanan</span>
                        <strong>Rp{{ number_format($grandTotal, 0, ',', '.') }}</strong>
                    </div>

                    <button type="submit" class="checkout-submit" @disabled(! $address)>
                        Buat Pesanan
                    </button>

                    <p class="checkout-note">
                        Total pembayaran = harga produk + ongkir + biaya admin.
                        Ongkir dihitung dari berat barang dan jarak antar kota.
                        Setiap penjual memiliki transaksi dan pembayaran tersendiri.
                    </p>
                </aside>
            </div>
        </form>

        {{-- Form tambah alamat; field-nya berada di dalam kartu alamat lewat atribut form="..." --}}
        <form id="new-address-form" action="{{ route('buyer.checkout.address.store') }}" method="POST">
            @csrf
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
.checkout-fee-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding-top: 12px;
    color: #64748b;
    font-size: 12px;
}
.address-picker { display: grid; gap: 7px; margin-top: 16px; }
.address-picker label, .address-grid label { color: #64748b; font-size: 11px; font-weight: 700; }
.address-picker select, .address-grid input, .address-grid select, .address-grid textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid var(--tm-border);
    border-radius: 9px;
    font-size: 12px;
    background: white;
}
.address-detail {
    margin-top: 12px;
    padding: 13px;
    border-radius: 10px;
    background: #f8fafc;
    font-size: 12px;
    line-height: 1.7;
    color: #334155;
}
.address-new { margin-top: 16px; }
.address-new summary { cursor: pointer; color: var(--tm-primary); font-size: 12px; font-weight: 800; }
.address-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 14px; }
.address-grid > div { display: grid; gap: 6px; }
.address-full { grid-column: 1 / -1; }
.address-save {
    margin-top: 14px;
    padding: 10px 18px;
    border: 0;
    border-radius: 9px;
    background: var(--tm-primary);
    color: white;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
}
.checkout-submit:disabled { opacity: .5; cursor: not-allowed; }
@media (max-width: 600px) { .address-grid { grid-template-columns: 1fr; } }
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