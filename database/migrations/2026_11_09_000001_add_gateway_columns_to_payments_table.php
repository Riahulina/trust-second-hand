<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('gateway_reference')->nullable()->after('external_id')->index(); // payment_request_id (pr-...) dari Xendit
            $table->string('gateway_payment_id')->nullable()->after('gateway_reference');   // payment_id (py-...) = bukti pembayaran
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['gateway_reference']);
            $table->dropColumn(['gateway_reference', 'gateway_payment_id']);
        });
    }
};
