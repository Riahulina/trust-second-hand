<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('price', 15, 2);
            $table->unsignedInteger('stock')->default(1);
            $table->enum('item_condition', ['like_new', 'good', 'fair', 'needs_repair']); // bukan "condition" karena reserved word MySQL
            $table->text('defect_notes')->nullable();   // kekurangan / kerusakan
            $table->unsignedInteger('weight_gram')->default(1000);
            $table->enum('status', ['draft', 'active', 'inactive', 'banned'])->default('draft');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
