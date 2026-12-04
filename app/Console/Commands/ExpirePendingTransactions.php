<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use App\Services\PaymentService;
use Illuminate\Console\Command;

class ExpirePendingTransactions extends Command
{
    protected $signature = 'transactions:expire';

    protected $description = 'Membatalkan transaksi yang melewati batas waktu pembayaran';

    public function handle(PaymentService $payments): int
    {
        $count = 0;

        Transaction::where('status', 'pending_payment')
            ->where('expires_at', '<', now())
            ->chunkById(50, function ($transactions) use ($payments, &$count) {
                foreach ($transactions as $transaction) {
                    if ($payments->cancelPendingTransaction($transaction, 'expired', 'transaction.expired')) {
                        $count++;
                    }
                }
            });

        $this->info("{$count} transaksi dibatalkan karena kedaluwarsa.");

        return self::SUCCESS;
    }
}
