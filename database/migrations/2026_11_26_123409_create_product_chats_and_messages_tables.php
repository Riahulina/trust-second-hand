<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_chats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('seller_profile_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(
                ['product_id', 'buyer_id', 'seller_profile_id'],
                'product_chats_product_buyer_seller_unique'
            );
        });

        Schema::create('product_chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_chat_id')
                ->constrained('product_chats')
                ->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['product_chat_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_chat_messages');
        Schema::dropIfExists('product_chats');
    }
};