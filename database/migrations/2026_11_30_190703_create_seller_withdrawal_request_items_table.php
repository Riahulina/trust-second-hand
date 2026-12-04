
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_withdrawal_request_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('withdrawal_request_id')
                ->constrained('seller_withdrawal_requests')
                ->cascadeOnDelete();

            $table->foreignId('seller_payout_id')
                ->constrained('seller_payouts')
                ->restrictOnDelete();

            // Bagian saldo transaksi yang dicairkan
            $table->decimal('amount', 15, 2);

            $table->timestamps();

            $table->unique(
                ['withdrawal_request_id', 'seller_payout_id'],
                'withdrawal_request_item_unique'
            );

            $table->index('seller_payout_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_withdrawal_request_items');
    }
};