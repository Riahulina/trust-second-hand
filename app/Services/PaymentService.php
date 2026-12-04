<?php

namespace App\Services;

use App\Models\MarketplaceBankAccount;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function __construct(
        private CartService $cartService
    ) {}

    public function bankAccounts()
    {
        return MarketplaceBankAccount::query()
            ->where('is_active', true)
            ->orderBy('bank_name')
            ->get();
    }

    public function banks()
    {
        return $this->bankAccounts();
    }

    public function createQrisSimulation(Transaction $transaction): Payment
    {
        return DB::transaction(function () use ($transaction) {
            $tx = Transaction::with(['details.product'])
                ->lockForUpdate()
                ->findOrFail($transaction->id);

            $this->validateTransaction($tx);

            $oldQrisPayments = $tx->payments()
                ->where('payment_method', 'qris_simulation')
                ->where('status', 'pending')
                ->lockForUpdate()
                ->get();

            foreach ($oldQrisPayments as $oldPayment) {
                $oldPayment->update(['status' => 'failed']);

                $oldPayment->logs()->create([
                    'event_type' => 'qris.replaced',
                    'payload' => [
                        'description' => 'QRIS lama diganti dengan kode pembayaran baru.',
                    ],
                    'ip_address' => request()->ip(),
                ]);
            }

            $this->failOtherPendingPayments($tx, 'qris_simulation');

            $payment = $tx->payments()->create([
                'external_id' => $this->generateReference($tx),
                'gateway' => 'local',
                'payment_method' => 'qris_simulation',
                'amount' => $tx->total_amount,
                'status' => 'pending',
                'expired_at' => $tx->expires_at,
            ]);

            $payment->logs()->create([
                'event_type' => 'qris.created',
                'payload' => [
                    'invoice_number' => $tx->invoice_number,
                    'payment_reference' => $payment->external_id,
                    'amount' => $payment->amount,
                    'description' => 'QRIS baru berhasil dibuat.',
                ],
                'ip_address' => request()->ip(),
            ]);

            return $payment;
        });
    }

    public function submitBankTransfer(
        Transaction $transaction,
        MarketplaceBankAccount $bankAccount,
        string $senderName,
        string $transferReference,
        UploadedFile $proof
    ): Payment {
        return DB::transaction(function () use (
            $transaction,
            $bankAccount,
            $senderName,
            $transferReference,
            $proof
        ) {
            $tx = Transaction::with(['details.product'])
                ->lockForUpdate()
                ->findOrFail($transaction->id);

            $this->validateTransaction($tx);

            $account = MarketplaceBankAccount::query()
                ->whereKey($bankAccount->id)
                ->where('is_active', true)
                ->first();

            if (! $account) {
                throw ValidationException::withMessages([
                    'bank_account' => 'Rekening tujuan sudah tidak aktif.',
                ]);
            }

            $payment = $tx->payments()
                ->where('payment_method', 'bank_transfer')
                ->where('status', 'pending')
                ->latest('id')
                ->first();

            $proofPath = Storage::disk('public')->putFile(
                'payment-proofs',
                $proof
            );

            if (! $proofPath) {
                throw ValidationException::withMessages([
                    'proof' => 'Bukti transfer gagal disimpan. Silakan coba kembali.',
                ]);
            }

            if ($payment) {
                if ($payment->proof_path) {
                    Storage::disk('public')->delete($payment->proof_path);
                }

                $payment->update([
                    'sender_name' => $senderName,
                    'transfer_reference' => $transferReference,
                    'proof_path' => $proofPath,
                    'destination_bank_name' => $account->bank_name,
                    'destination_account_number' => $account->account_number,
                    'destination_account_holder' => $account->account_holder,
                ]);
            } else {
                $this->failOtherPendingPayments($tx, 'bank_transfer');

                $payment = $tx->payments()->create([
                    'external_id' => $this->generateReference($tx),
                    'gateway' => 'manual',
                    'payment_method' => 'bank_transfer',
                    'amount' => $tx->total_amount,
                    'status' => 'pending',
                    'expired_at' => $tx->expires_at,
                    'sender_name' => $senderName,
                    'transfer_reference' => $transferReference,
                    'proof_path' => $proofPath,
                    'destination_bank_name' => $account->bank_name,
                    'destination_account_number' => $account->account_number,
                    'destination_account_holder' => $account->account_holder,
                ]);
            }

            $payment->logs()->create([
                'event_type' => 'bank_transfer.submitted',
                'payload' => [
                    'sender_name' => $senderName,
                    'transfer_reference' => $transferReference,
                    'destination_bank' => $account->bank_name,
                    'destination_account' => $account->account_number,
                    'description' => 'Bukti transfer dikirim dan menunggu verifikasi admin.',
                ],
                'ip_address' => request()->ip(),
            ]);

            return $payment;
        });
    }

    public function confirmQrisSimulation(
        Payment $payment,
        User $buyer
    ): bool {
        abort_unless(
            $payment->transaction()->where('buyer_id', $buyer->id)->exists(),
            403
        );

        if ($payment->payment_method !== 'qris_simulation') {
            throw ValidationException::withMessages([
                'payment' => 'Metode pembayaran ini bukan QRIS simulasi.',
            ]);
        }

        return $this->confirmPayment($payment, $buyer, false);
    }

    public function verifyBankTransfer(
        Payment $payment,
        User $admin
    ): bool {
        if ($payment->payment_method !== 'bank_transfer') {
            throw ValidationException::withMessages([
                'payment' => 'Pembayaran ini bukan transfer bank manual.',
            ]);
        }

        if (! $payment->proof_path) {
            throw ValidationException::withMessages([
                'payment' => 'Bukti transfer belum diunggah oleh pembeli.',
            ]);
        }

        return $this->confirmPayment($payment, $admin, true);
    }

    private function confirmPayment(
        Payment $payment,
        User $actor,
        bool $manualVerification
    ): bool {
        return DB::transaction(function () use (
            $payment,
            $actor,
            $manualVerification
        ) {
            $lockedPayment = Payment::query()
                ->lockForUpdate()
                ->findOrFail($payment->id);

            if ($lockedPayment->status === 'paid') {
                return true;
            }

            if ($lockedPayment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah tidak dapat diproses.',
                ]);
            }

            $tx = Transaction::with(['details'])
                ->lockForUpdate()
                ->findOrFail($lockedPayment->transaction_id);

            if ($tx->status !== 'pending_payment') {
                throw ValidationException::withMessages([
                    'payment' => 'Transaksi sudah tidak menunggu pembayaran.',
                ]);
            }

            if (! $tx->expires_at || $tx->expires_at->lte(now())) {
                throw ValidationException::withMessages([
                    'payment' => 'Batas waktu pembayaran sudah berakhir.',
                ]);
            }

            $lockedPayment->update([
                'status' => 'paid',
                'paid_at' => now(),
                'verified_by' => $manualVerification ? $actor->id : null,
                'verified_at' => $manualVerification ? now() : null,
            ]);

            $tx->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            $oversold = [];

            foreach ($tx->details->sortBy('product_id') as $detail) {
                $product = Product::withTrashed()
                    ->whereKey($detail->product_id)
                    ->lockForUpdate()
                    ->first();

                if (! $product) {
                    continue;
                }

                if ($product->stock >= $detail->quantity) {
                    $product->decrement('stock', $detail->quantity);
                } else {
                    $product->update(['stock' => 0]);

                    $oversold[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'requested_quantity' => $detail->quantity,
                        'available_stock' => $product->stock,
                    ];
                }
            }

            $lockedPayment->logs()->create([
                'event_type' => $manualVerification
                    ? 'bank_transfer.verified'
                    : 'qris_simulation.confirmed',
                'payload' => [
                    'transaction_id' => $tx->id,
                    'invoice_number' => $tx->invoice_number,
                    'amount' => $lockedPayment->amount,
                    'confirmed_by' => $actor->id,
                    'description' => $manualVerification
                        ? 'Transfer bank diverifikasi oleh admin.'
                        : 'Konfirmasi pembayaran QRIS simulasi oleh pembeli.',
                ],
                'ip_address' => request()->ip(),
            ]);

            ActivityLogger::log(
                $actor,
                'transaction.paid',
                $tx,
                $manualVerification
                    ? 'Pembayaran transfer bank diverifikasi oleh admin.'
                    : 'Pembayaran QRIS simulasi dikonfirmasi oleh pembeli.',
                [
                    'payment_id' => $lockedPayment->id,
                    'payment_method' => $lockedPayment->payment_method,
                    'amount' => $lockedPayment->amount,
                ]
            );

            if (! empty($oversold)) {
                ActivityLogger::log(
                    null,
                    'transaction.oversold',
                    $tx,
                    'Stok produk tidak mencukupi saat pembayaran dikonfirmasi.',
                    ['products' => $oversold]
                );
            }

            return true;
        });
    }

    public function cancelPendingTransaction(
        Transaction $transaction,
        string $paymentStatus,
        string $action,
        ?User $actor = null
    ): bool {
        if (! in_array($paymentStatus, ['failed', 'expired'], true)) {
            throw ValidationException::withMessages([
                'payment' => 'Status pembayaran untuk pembatalan tidak valid.',
            ]);
        }

        return DB::transaction(function () use (
            $transaction,
            $paymentStatus,
            $action,
            $actor
        ) {
            $tx = Transaction::query()
                ->lockForUpdate()
                ->find($transaction->id);

            if (! $tx || $tx->status !== 'pending_payment') {
                return false;
            }

            $payments = $tx->payments()
                ->where('status', 'pending')
                ->lockForUpdate()
                ->get();

            foreach ($payments as $payment) {
                $payment->update(['status' => $paymentStatus]);

                $payment->logs()->create([
                    'event_type' => 'payment.' . $paymentStatus,
                    'payload' => [
                        'description' => 'Pembayaran dibatalkan atau kedaluwarsa.',
                    ],
                    'ip_address' => request()->ip(),
                ]);
            }

            $tx->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);

            ActivityLogger::log(
                $actor,
                $action,
                $tx,
                'Transaksi dibatalkan atau kedaluwarsa.'
            );

            return true;
        });
    }

    private function validateTransaction(Transaction $transaction): void
    {
        if ($transaction->status !== 'pending_payment') {
            throw ValidationException::withMessages([
                'transaction' => 'Transaksi tidak sedang menunggu pembayaran.',
            ]);
        }

        if (
            ! $transaction->expires_at ||
            $transaction->expires_at->lte(now()->addMinute())
        ) {
            throw ValidationException::withMessages([
                'transaction' => 'Batas waktu pembayaran sudah berakhir.',
            ]);
        }

        $errors = [];

        foreach ($transaction->details as $detail) {
            $issue = $this->cartService->issueForProduct(
                $detail->product,
                $detail->quantity,
                $transaction->id
            );

            if ($issue) {
                $errors[] = $issue;
            }
        }

        if (! empty($errors)) {
            throw ValidationException::withMessages([
                'stock' => $errors,
            ]);
        }
    }

    private function failOtherPendingPayments(
        Transaction $transaction,
        string $exceptMethod
    ): void {
        $payments = $transaction->payments()
            ->where('status', 'pending')
            ->where('payment_method', '!=', $exceptMethod)
            ->get();

        foreach ($payments as $payment) {
            $payment->update(['status' => 'failed']);

            $payment->logs()->create([
                'event_type' => 'payment.method_changed',
                'payload' => [
                    'description' => 'Metode pembayaran diganti oleh pembeli.',
                ],
                'ip_address' => request()->ip(),
            ]);
        }
    }

    private function generateReference(Transaction $transaction): string
    {
        $attempt = $transaction->payments()->count() + 1;

        return $transaction->invoice_number . '-P' . $attempt;
    }
}