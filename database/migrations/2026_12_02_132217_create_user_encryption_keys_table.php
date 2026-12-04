<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_encryption_keys', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            // Kunci publik ECDH milik pengguna
            $table->text('public_key');

            // Algoritma pertukaran kunci
            $table->string('algorithm', 50)->default('ECDH-P256');

            // Versi kunci untuk mendukung rotasi di masa depan
            $table->unsignedInteger('key_version')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_encryption_keys');
    }
};
