<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'google2fa_last_used_counter')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('google2fa_last_used_counter')
                    ->nullable()
                    ->after('google2fa_enabled_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'google2fa_last_used_counter')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('google2fa_last_used_counter');
            });
        }
    }
};
