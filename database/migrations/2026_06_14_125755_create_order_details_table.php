<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_details', function (Blueprint $table) {

            $table->id();

            // Relasi ke tabel orders
            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            // Relasi ke tabel products
            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            // Jumlah pesanan
            $table->integer('qty')->default(1);

            // Harga produk saat transaksi
            $table->decimal('harga_satuan', 12, 2);

            // qty × harga_satuan
            $table->decimal('subtotal', 12, 2);

            // Catatan pelanggan
            $table->text('catatan')->nullable();

            // Status item
            $table->enum('status', [
                'pending',
                'diproses',
                'siap',
                'diantar',
                'selesai',
                'dibatalkan'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
