<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->integer('rating')->default(5);
            $table->text('review')->nullable();
            // Ganti JSON dengan TEXT untuk kompatibilitas
            $table->text('images')->nullable(); // Simpan sebagai JSON string
            $table->text('advantages')->nullable(); // Simpan sebagai JSON string
            $table->text('disadvantages')->nullable(); // Simpan sebagai JSON string
            $table->boolean('is_verified_purchase')->default(false);
            $table->boolean('is_approved')->default(false);
            $table->timestamps();
            
            // Index untuk performa
            $table->index(['product_id', 'is_approved']);
            $table->index('rating');
        });
    }

    public function down()
    {
        Schema::dropIfExists('reviews');
    }
};
