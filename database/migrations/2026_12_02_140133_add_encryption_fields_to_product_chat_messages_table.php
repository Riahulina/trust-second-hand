<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_chat_messages', function (Blueprint $table) {
            $table->string('encryption_iv', 64)->nullable()->after('message');
            $table->unsignedSmallInteger('encryption_version')->nullable()->after('encryption_iv');
        });
    }

    public function down(): void
    {
        Schema::table('product_chat_messages', function (Blueprint $table) {
            $table->dropColumn([
                'encryption_iv',
                'encryption_version',
            ]);
        });
    }
};
