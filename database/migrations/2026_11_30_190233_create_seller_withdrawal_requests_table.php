<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_withdrawal_requests', function (Blueprint $table) {
            $table->id();

            // Pemilik pengajuan
            $table->foreignId('seller_profile_id')
                ->constrained('seller_profiles')
                ->restrictOnDelete();

            // Rekening yang digunakan saat pengajuan dibuat
            $table->foreignId('seller_bank_account_id')
                ->nullable()
                ->constrained('seller_bank_accounts')
                ->nullOnDelete();

            // Snapshot informasi rekening tujuan
            $table->string('bank_name', 100);
            $table->string('account_number', 50);
            $table->string('account_holder', 150);

            // Nominal yang ingin dicairkan penjual
            $table->decimal('amount', 15, 2);

            // Status pengajuan
            $table->enum('status', [
                'pending',
                'processing',
                'paid',
                'failed',
            ])->default('pending');

            // Informasi penyelesaian oleh admin
            $table->string('reference', 100)->nullable();
            $table->string('proof_path')->nullable();
            $table->text('note')->nullable();

            $table->foreignId('paid_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index(['seller_profile_id', 'status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_withdrawal_requests');
    }
};