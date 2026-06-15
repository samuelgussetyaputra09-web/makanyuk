<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {

            $table->id();

            // User yang memesan
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Waktu pemesanan
            $table->dateTime('tanggal_order');

            // Total seluruh pesanan
            $table->decimal('total_harga', 12, 2)
                ->default(0);

            // Status pesanan
            $table->enum('status', [
                'pending',
                'diproses',
                'selesai',
                'dibatalkan'
            ])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};