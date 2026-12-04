<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('destination_bank_name', 100)->nullable();
            $table->string('destination_account_number', 50)->nullable();
            $table->string('destination_account_holder', 150)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'destination_bank_name',
                'destination_account_number',
                'destination_account_holder',
            ]);
        });
    }
};