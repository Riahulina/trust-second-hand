@extends('layouts.buyer')

@section('title', 'Pembayaran Pesanan')

@section('buyer-content')
<main class="payment-container">
    <div class="payment-heading">
        <span>PEMBAYARAN PESANAN</span>
        <h1>Selesaikan Pembayaran</h1>
        <p>Pilih metode pembayaran yang tersedia untuk menyelesaikan pesanan Anda.</p>
    </div>

    @if (session('success'))
        <div class="payment-alert success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="payment-alert danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="payment-alert danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if ($relatedTransactions->count() > 1)
        <section class="payment-card">
            <h2>Daftar Transaksi Checkout</h2>
            <p class="payment-muted">Setiap penjual memiliki transaksi dan pembayaran masing-masing.</p>

            <div class="payment-related-list">
                @foreach ($relatedTransactions as $related)
                    <a href="{{ route('buyer.payment.show', $related->id) }}"
                       class="payment-related-item {{ $related->id === $transaction->id ? 'selected' : '' }}">
                        <div>
                            <strong>{{ $related->invoice_number }}</strong>
                            <span>{{ $related->sellerProfile->store_name ?? 'Toko Penjual' }}</span>
                        </div>
                        <div class="payment-related-right">
                            <strong>Rp{{ number_format($related->total_amount, 0, ',', '.') }}</strong>
                            <span>{{ str_replace('_', ' ', ucfirst($related->status)) }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="payment-card">
        <div class="payment-invoice">
            <div>
                <span>Nomor Invoice</span>
                <strong>{{ $transaction->invoice_number }}</strong>
            </div>
            <span class="payment-status">{{ str_replace('_', ' ', ucfirst($transaction->status)) }}</span>
        </div>

        <div class="payment-amount">
            <span>Total Tagihan</span>
            <strong>Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}</strong>
        </div>

        @if ($transaction->status === 'pending_payment')
            @php
                $payment = $transaction->latestPayment;
            @endphp

            @if ($payment && $payment->status === 'pending' && $payment->payment_method === 'qris_simulation')
                <div class="payment-method-box">
                    <h2>QRIS</h2>
                    <p class="payment-muted">Pindai QR Code berikut untuk melakukan pembayaran sesuai nominal tagihan.</p>

                    <div class="qris-area">
                        <img
                            src="{{ route('buyer.payment.qris', [$transaction->id, $payment->id]) }}"
                            alt="QR Code pembayaran"
                            class="qris-image"
                        >
                        <strong>{{ $transaction->invoice_number }}</strong>
                        <span>Rp{{ number_format($payment->amount, 0, ',', '.') }}</span>
                    </div>

                    

                    <form action="{{ route('buyer.payment.confirm-qris', [$transaction->id, $payment->id]) }}" method="POST">
                        @csrf
                        <button type="submit" class="payment-submit">
                            Saya Sudah Membayar
                        </button>
                    </form>
                </div>

            @elseif ($payment && $payment->status === 'pending' && $payment->payment_method === 'bank_transfer')
                <div class="payment-method-box">
                    <h2>Transfer Bank Manual</h2>
                    <p class="payment-muted">Silakan transfer sesuai nominal tagihan ke rekening marketplace berikut.</p>

                    <div class="destination-account">
                        <span>Bank Tujuan</span>
                        <strong>{{ $payment->destination_bank_name }}</strong>
                        <span>Nomor Rekening</span>
                        <strong class="account-number">{{ $payment->destination_account_number }}</strong>
                        <span>Atas Nama</span>
                        <strong>{{ $payment->destination_account_holder }}</strong>
                    </div>

                    @if ($payment->proof_path)
                        <div class="payment-notice">
                            <strong>Bukti transfer sudah dikirim.</strong><br>
                            Nama pengirim: {{ $payment->sender_name }}<br>
                            Referensi: {{ $payment->transfer_reference }}<br>
                            Status: Menunggu verifikasi admin.
                        </div>
                    @else
                        <form action="{{ route('buyer.payment.transfer', $transaction->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <label class="payment-label" for="bank_account_id">Pilih Rekening Tujuan</label>
                            <select name="bank_account_id" id="bank_account_id" class="payment-input" required>
                                <option value="">Pilih rekening</option>
                                @foreach ($bankAccounts as $account)
                                    <option value="{{ $account->id }}" @selected(old('bank_account_id') == $account->id)>
                                        {{ $account->bank_name }} - {{ $account->account_number }}
                                    </option>
                                @endforeach
                            </select>

                            <label class="payment-label" for="sender_name">Nama Pengirim</label>
                            <input type="text" name="sender_name" id="sender_name" class="payment-input"
                                   value="{{ old('sender_name') }}" maxlength="150" required>

                            <label class="payment-label" for="transfer_reference">Nomor Referensi Transfer (Opsional)</label>
                                <input type="text" name="transfer_reference" id="transfer_reference" class="payment-input"
                                       value="{{ old('transfer_reference') }}" maxlength="100">
                                <small class="payment-help">Isi jika tersedia. Jika tidak ada nomor referensi dari bank, kolom ini boleh dikosongkan.</small>

                            <label class="payment-label" for="proof">Bukti Transfer</label>
                            <input type="file" name="proof" id="proof" class="payment-input"
                                   accept=".jpg,.jpeg,.png,.pdf" required>
                            <small class="payment-help">Format JPG, PNG, atau PDF. Maksimal 5 MB.</small>

                            <button type="submit" class="payment-submit">Kirim Bukti Transfer</button>
                        </form>
                    @endif
                </div>

            @else
                <div class="payment-method-box">
                    <h2>Pilih Metode Pembayaran</h2>
                    <p class="payment-muted">Silakan pilih salah satu metode pembayaran berikut.</p>

                    <div class="payment-options">
                        <form action="{{ route('buyer.payment.create', $transaction->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="payment_method" value="qris_simulation">
                            <div class="method-option">
                                <strong>QRIS</strong>
                                <p>QR Code dibuat berdasarkan invoice dan nominal transaksi Anda.</p>
                                <button type="submit" class="payment-submit">Pilih QRIS</button>
                            </div>
                        </form>

                        <div class="method-option">
                            <strong>Transfer Bank Manual</strong>
                            <p>Transfer ke rekening marketplace dan unggah bukti untuk diverifikasi admin.</p>

                            @if ($bankAccounts->isNotEmpty())
                                <form action="{{ route('buyer.payment.transfer', $transaction->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <label class="payment-label" for="bank_account_id">Rekening Tujuan</label>
                                    <select name="bank_account_id" id="bank_account_id" class="payment-input" required>
                                        <option value="">Pilih rekening</option>
                                        @foreach ($bankAccounts as $account)
                                            <option value="{{ $account->id }}">
                                                {{ $account->bank_name }} - {{ $account->account_number }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <label class="payment-label" for="sender_name">Nama Pengirim</label>
                                    <input type="text" name="sender_name" id="sender_name" class="payment-input"
                                           value="{{ old('sender_name') }}" maxlength="150" required>

                                    <label class="payment-label" for="transfer_reference">Nomor Referensi Transfer (Opsional)</label>
                                        <input type="text" name="transfer_reference" id="transfer_reference" class="payment-input"
                                               value="{{ old('transfer_reference') }}" maxlength="100">
                                        <small class="payment-help">Isi jika tersedia. Jika tidak ada nomor referensi dari bank, kolom ini boleh dikosongkan.</small>

                                    <label class="payment-label" for="proof">Bukti Transfer</label>
                                    <input type="file" name="proof" id="proof" class="payment-input"
                                           accept=".jpg,.jpeg,.png,.pdf" required>
                                    <small class="payment-help">Format JPG, PNG, atau PDF. Maksimal 5 MB.</small>

                                    <button type="submit" class="payment-submit">Kirim Bukti Transfer</button>
                                </form>
                            @else
                                <div class="payment-notice">Rekening tujuan transfer belum tersedia. Silakan gunakan metode pembayaran lain yang tersedia.</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="payment-expiry">
                <span>Batas pembayaran</span>
                <strong>{{ optional($transaction->expires_at)->format('d M Y, H:i') ?? '-' }}</strong>
            </div>

        @elseif ($transaction->status === 'paid')
            <div class="payment-result paid">
                <span>✓</span>
                <div>
                    <strong>Pembayaran Berhasil</strong>
                    <p>Pembayaran telah dikonfirmasi. Pesanan sedang menunggu proses selanjutnya.</p>
                </div>
            </div>
        @elseif ($transaction->status === 'cancelled')
            <div class="payment-result failed">
                <strong>Transaksi Dibatalkan</strong>
                <p>Transaksi ini sudah tidak dapat dibayar.</p>
            </div>
        @else
            <div class="payment-result">
                <strong>Status: {{ str_replace('_', ' ', ucfirst($transaction->status)) }}</strong>
                <p>Silakan periksa kembali status transaksi Anda.</p>
            </div>
        @endif
    </section>

    <section class="payment-card">
        <h2>Rincian Pesanan</h2>

        @foreach ($transaction->details as $detail)
            <div class="payment-product">
                <div>
                    <strong>{{ $detail->product_name }}</strong>
                    <span>{{ $detail->quantity }} × Rp{{ number_format($detail->price, 0, ',', '.') }}</span>
                </div>
                <strong>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</strong>
            </div>
        @endforeach

        <div class="payment-breakdown">
            <div>
                <span>Subtotal produk</span>
                <strong>Rp{{ number_format($transaction->subtotal, 0, ',', '.') }}</strong>
            </div>
            <div>
                <span>Ongkir</span>
                <strong>Rp{{ number_format($transaction->shipping_cost, 0, ',', '.') }}</strong>
            </div>
            <div>
                <span>Biaya admin</span>
                <strong>Rp{{ number_format($transaction->admin_fee, 0, ',', '.') }}</strong>
            </div>
            <div class="final">
                <span>Total</span>
                <strong>Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}</strong>
            </div>
        </div>
    </section>

    <a href="{{ route('buyer.beranda') }}" class="payment-back">Kembali ke Beranda</a>
</main>
@endsection

@push('styles')
<style>
.payment-container {
    --tm-primary: #be405b;
    --tm-primary-hover: #a8324c;
    --tm-primary-soft: #fff1f2;
    --tm-primary-border: #fecdd3;
    width: 100%;
    max-width: 900px;
    margin: auto;
    padding: 38px 24px 55px;
}
.payment-heading { margin-bottom: 24px; }
.payment-heading > span {
    color: var(--tm-primary);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}
.payment-heading h1 { margin: 7px 0; font-size: 27px; font-weight: 800; }
.payment-heading p, .payment-muted { color: #64748b; font-size: 12px; line-height: 1.7; }
.payment-card {
    padding: 22px;
    margin-bottom: 17px;
    background: white;
    border: 1px solid var(--tm-border);
    border-radius: 14px;
    box-shadow: var(--tm-shadow);
}
.payment-card h2, .payment-method-box h2 { margin: 0 0 8px; font-size: 15px; font-weight: 800; }
.payment-alert { padding: 13px 15px; margin-bottom: 16px; border-radius: 9px; font-size: 12px; }
.payment-alert.success { background: #dcfce7; color: #166534; }
.payment-alert.danger { background: #fee2e2; color: #991b1b; }
.payment-related-list { margin-top: 15px; }
.payment-related-item {
    display: flex; justify-content: space-between; gap: 15px;
    padding: 14px 0; border-bottom: 1px solid var(--tm-border);
}
.payment-related-item.selected {
    background: var(--tm-primary-soft); padding-left: 10px; padding-right: 10px; border-radius: 8px;
}
.payment-related-item div { display: flex; flex-direction: column; gap: 5px; }
.payment-related-item strong { font-size: 11px; }
.payment-related-item span { color: #64748b; font-size: 10px; }
.payment-related-right { text-align: right; }
.payment-invoice { display: flex; justify-content: space-between; gap: 15px; align-items: center; }
.payment-invoice div { display: flex; flex-direction: column; gap: 6px; }
.payment-invoice div span, .payment-amount > span { color: #64748b; font-size: 10px; }
.payment-invoice div strong { font-size: 13px; }
.payment-status {
    padding: 6px 10px; border-radius: 20px; background: #fef3c7;
    color: #92400e; font-size: 10px; font-weight: 800;
}
.payment-amount {
    display: flex; flex-direction: column; gap: 7px; padding: 22px 0;
    margin-top: 18px; border-top: 1px solid var(--tm-border); border-bottom: 1px solid var(--tm-border);
}
.payment-amount strong { color: var(--tm-primary); font-size: 27px; font-weight: 800; }
.payment-method-box { margin-top: 20px; }
.payment-options { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-top: 18px; }
.method-option {
    height: 100%; padding: 17px; border: 1px solid var(--tm-primary-border);
    border-radius: 11px; background: #fffafa;
}
.method-option > strong { font-size: 13px; }
.method-option p { color: #64748b; font-size: 11px; line-height: 1.7; min-height: 48px; }
.payment-submit {
    display: block; width: 100%; padding: 13px; margin-top: 16px;
    border: 0; border-radius: 9px; background: var(--tm-primary);
    color: white; font-size: 12px; font-weight: 800; cursor: pointer;
}
.payment-submit:hover { background: var(--tm-primary-hover); }
.qris-area {
    display: flex; flex-direction: column; align-items: center; gap: 9px;
    padding: 20px; margin: 18px auto; max-width: 360px;
    border: 1px solid var(--tm-primary-border); border-radius: 12px; background: #fffafa;
}
.qris-image { display: block; width: 260px; max-width: 100%; height: auto; }
.qris-area strong { font-size: 12px; }
.qris-area span { color: var(--tm-primary); font-size: 19px; font-weight: 800; }
.destination-account {
    display: flex; flex-direction: column; gap: 6px; padding: 17px;
    margin: 17px 0; border: 1px solid var(--tm-primary-border);
    border-radius: 10px; background: var(--tm-primary-soft);
}
.destination-account span { color: #9f1239; font-size: 10px; }
.destination-account strong { color: #881337; font-size: 13px; margin-bottom: 8px; }
.destination-account .account-number { font-size: 21px; letter-spacing: 1px; }
.payment-notice {
    padding: 13px; margin: 15px 0; border-radius: 9px;
    background: #fff1f2; color: #9f1239; font-size: 11px; line-height: 1.8;
}
.payment-label { display: block; margin: 14px 0 6px; font-size: 11px; font-weight: 800; }
.payment-input {
    display: block; width: 100%; padding: 11px 12px;
    border: 1px solid var(--tm-primary-border); border-radius: 8px;
    background: white; color: #3f2630; font-size: 12px;
}
.payment-input:focus { outline: 2px solid #fbc4cd; border-color: var(--tm-primary); }
.payment-help { display: block; margin-top: 6px; color: #64748b; font-size: 10px; }
.payment-expiry {
    display: flex; justify-content: space-between; gap: 10px;
    padding-top: 14px; margin-top: 17px; border-top: 1px solid var(--tm-border); font-size: 11px;
}
.payment-product, .payment-breakdown > div {
    display: flex; justify-content: space-between; gap: 15px;
    padding: 13px 0; border-bottom: 1px solid var(--tm-border);
}
.payment-product div { display: flex; flex-direction: column; gap: 5px; }
.payment-product strong, .payment-breakdown strong { font-size: 11px; }
.payment-product span, .payment-breakdown span { color: #64748b; font-size: 10px; }
.payment-breakdown { margin-top: 12px; }
.payment-breakdown .final { padding-top: 16px; border-bottom: 0; }
.payment-breakdown .final strong { color: var(--tm-primary); font-size: 15px; }
.payment-result { display: flex; gap: 12px; padding: 17px; margin-top: 18px; border-radius: 10px; background: #f1f5f9; }
.payment-result.paid { background: #dcfce7; color: #166534; }
.payment-result.failed { background: #fee2e2; color: #991b1b; }
.payment-result > span { font-size: 22px; font-weight: 900; }
.payment-result strong { font-size: 13px; }
.payment-result p { margin: 5px 0 0; font-size: 11px; line-height: 1.6; }
.payment-back { display: inline-block; margin-top: 5px; color: var(--tm-primary); font-size: 12px; font-weight: 800; }
.payment-back:hover { color: var(--tm-primary-hover); }
@media (max-width: 650px) {
    .payment-container { padding: 25px 15px; }
    .payment-card { padding: 16px; }
    .payment-options { grid-template-columns: 1fr; }
    .payment-amount strong { font-size: 23px; }
}
</style>
@endpush