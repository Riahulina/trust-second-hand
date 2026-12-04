<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('aspect');                    // contoh: layar, bodi, baterai
            $table->text('description');
            $table->enum('severity', ['minor', 'moderate', 'major'])->default('minor');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_conditions');
    }
};
