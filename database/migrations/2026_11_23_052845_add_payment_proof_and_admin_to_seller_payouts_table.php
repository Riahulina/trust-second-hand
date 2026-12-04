<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seller_payouts', function (Blueprint $table) {
            $table->string('proof_path')->nullable()->after('reference');

            $table->foreignId('paid_by')
                ->nullable()
                ->after('paid_at')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('seller_payouts', function (Blueprint $table) {
            $table->dropForeign(['paid_by']);
            $table->dropColumn(['proof_path', 'paid_by']);
        });
    }
};