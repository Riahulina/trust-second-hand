<?php

namespace App\Console\Commands;

use App\Services\OrderService;
use App\Services\RefundService;
use Illuminate\Console\Command;

class AutoProgressOrders extends Command
{
    protected $signature = 'orders:auto-progress';

    protected $description = 'Otomatis: pesanan dikirim -> diterima, diterima -> selesai, dan refund tanpa tanggapan penjual -> admin';

    public function handle(OrderService $orders, RefundService $refunds): int
    {
        $result = $orders->autoProgress();
        $escalated = $refunds->escalateOverdue();

        $this->info("Diterima otomatis: {$result['auto_received']}, selesai otomatis: {$result['auto_completed']}, refund naik ke admin: {$escalated}.");

        return self::SUCCESS;
    }
}
