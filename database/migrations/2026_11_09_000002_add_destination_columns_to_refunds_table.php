<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('refunds', function (Blueprint $table) {
            // Virtual Account tidak bisa direfund ke sumbernya, jadi pembeli menyebut rekening tujuan
            $table->string('refund_bank_name')->nullable()->after('description');
            $table->string('refund_account_number', 30)->nullable()->after('refund_bank_name');
            $table->string('refund_account_holder')->nullable()->after('refund_account_number');
            $table->string('refund_reference')->nullable()->after('refund_amount');   // nomor referensi transfer dari admin
            $table->boolean('restocked')->default(false)->after('refund_reference');
            $table->timestamp('completed_at')->nullable()->after('decided_at');
        });
    }

    public function down(): void
    {
        Schema::table('refunds', function (Blueprint $table) {
            $table->dropColumn([
                'refund_bank_name', 'refund_account_number', 'refund_account_holder',
                'refund_reference', 'restocked', 'completed_at',
            ]);
        });
    }
};
