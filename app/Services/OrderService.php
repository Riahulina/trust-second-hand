<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(private PayoutService $payouts)
    {
    }

    /** Penjual mulai memproses pesanan. paid -> processing */
    public function process(Transaction $transaction, User $seller): Transaction
    {
        return DB::transaction(function () use ($transaction, $seller) {
            $tx = $this->lock($transaction);

            $this->assertStatus(
                $tx,
                ['paid'],
                'Pesanan hanya bisa diproses jika sudah dibayar.'
            );

            $tx->update(['status' => 'processing']);

            ActivityLogger::log(
                $seller,
                'order.processing',
                $tx,
                "Penjual memproses pesanan {$tx->invoice_number}."
            );

            return $tx;
        });
    }

    /** Penjual menandai barang sudah dikirim. paid|processing -> shipped */
    public function ship(Transaction $transaction, User $seller): Transaction
    {
        return DB::transaction(function () use ($transaction, $seller) {
            $tx = $this->lock($transaction);

            $this->assertStatus(
                $tx,
                ['paid', 'processing'],
                'Pesanan hanya bisa ditandai dikirim setelah dibayar.'
            );

            Shipment::create([
                'transaction_id' => $tx->id,
                'courier' => null,
                'service' => null,
                'tracking_number' => null,
                'status' => 'shipped',
                'shipped_at' => now(),
            ]);

            $tx->update(['status' => 'shipped']);

            ActivityLogger::log(
                $seller,
                'order.shipped',
                $tx,
                "Penjual menandai barang pesanan {$tx->invoice_number} sudah dikirim."
            );

            return $tx;
        });
    }

    /** Pembeli mengonfirmasi barang sudah diterima. shipped -> delivered */
    public function confirmReceived(
        Transaction $transaction,
        ?User $actor = null,
        string $action = 'order.received'
    ): Transaction {
        return DB::transaction(function () use ($transaction, $actor, $action) {
            $tx = $this->lock($transaction);

            $this->assertStatus(
                $tx,
                ['shipped'],
                'Pesanan belum ditandai dikirim oleh penjual.'
            );

            $tx->shipment?->update([
                'status' => 'delivered',
                'delivered_at' => now(),
            ]);

            $tx->update(['status' => 'delivered']);

            ActivityLogger::log(
                $actor,
                $action,
                $tx,
                "Pesanan {$tx->invoice_number} telah diterima."
            );

            return $tx;
        });
    }

    /**
     * Menyelesaikan transaksi dan membuat antrean pencairan dana penjual.
     * $from = status asal yang diizinkan.
     * $deduction = potongan dana penjual (refund sebagian).
     */
    public function complete(
        Transaction $transaction,
        ?User $actor = null,
        string $action = 'order.completed',
        array $from = ['delivered'],
        float $deduction = 0
    ): Transaction {
        return DB::transaction(function () use ($transaction, $actor, $action, $from, $deduction) {
            $tx = $this->lock($transaction);

            $this->assertStatus(
                $tx,
                $from,
                'Transaksi belum bisa diselesaikan pada status ini.'
            );

            $tx->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $this->payouts->createForTransaction($tx, $deduction);

            ActivityLogger::log(
                $actor,
                $action,
                $tx,
                "Transaksi {$tx->invoice_number} selesai."
            );

            return $tx;
        });
    }

    /** Dijalankan terjadwal: shipped lama -> delivered, delivered lewat jendela refund -> completed. */
    public function autoProgress(): array
    {
        $received = 0;
        $completed = 0;

        Transaction::where('status', 'shipped')
            ->whereHas('shipment', fn ($q) => $q->where(
                'shipped_at',
                '<',
                now()->subDays((int) config('marketplace.auto_deliver_days'))
            ))
            ->chunkById(50, function ($rows) use (&$received) {
                foreach ($rows as $tx) {
                    try {
                        $this->confirmReceived($tx, null, 'order.auto_received');
                        $received++;
                    } catch (ValidationException $e) {
                        // Status berubah di tengah proses, lewati.
                    }
                }
            });

        Transaction::where('status', 'delivered')
            ->whereHas('shipment', fn ($q) => $q->where(
                'delivered_at',
                '<',
                now()->subDays((int) config('marketplace.refund_window_days'))
            ))
            ->chunkById(50, function ($rows) use (&$completed) {
                foreach ($rows as $tx) {
                    try {
                        $this->complete($tx, null, 'order.auto_completed');
                        $completed++;
                    } catch (ValidationException $e) {
                        // Status berubah di tengah proses, lewati.
                    }
                }
            });

        return [
            'auto_received' => $received,
            'auto_completed' => $completed,
        ];
    }

    private function lock(Transaction $transaction): Transaction
    {
        return Transaction::with('shipment')
            ->lockForUpdate()
            ->findOrFail($transaction->id);
    }

    private function assertStatus(Transaction $tx, array $allowed, string $message): void
    {
        if (! in_array($tx->status, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => [$message],
            ]);
        }
    }
}
