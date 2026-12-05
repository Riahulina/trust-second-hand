<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom Google Authenticator admin.
     * Setiap kolom dicek dulu supaya aman dijalankan di database kosong
     * maupun di database lama yang kolomnya sudah dibuat manual.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'google2fa_secret')) {
            Schema::table('users', function (Blueprint $table) {
                $table->text('google2fa_secret')->nullable();
            });
        }

        if (! Schema::hasColumn('users', 'google2fa_enabled_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('google2fa_enabled_at')->nullable();
            });
        }

        if (! Schema::hasColumn('users', 'google2fa_last_used_counter')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('google2fa_last_used_counter')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['google2fa_last_used_counter', 'google2fa_enabled_at', 'google2fa_secret'] as $column) {
            if (Schema::hasColumn('users', $column)) {
                Schema::table('users', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
