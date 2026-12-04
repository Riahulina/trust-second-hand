<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seller_verifications', function (Blueprint $table) {
            $table->char('identity_number_hash', 64)
                ->nullable()
                ->after('identity_number');

            $table->index('identity_number_hash');
        });
    }

    public function down(): void
    {
        Schema::table('seller_verifications', function (Blueprint $table) {
            $table->dropIndex(['identity_number_hash']);
            $table->dropColumn('identity_number_hash');
        });
    }
};