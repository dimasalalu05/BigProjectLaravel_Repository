<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel detail keranjang
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();

            // Relasi ke keranjang belanja
            $table->foreignId('cart_id')
                ->constrained()
                ->cascadeOnDelete();

            // Pasangan ini menunjuk ke record products atau bundles sesuai item_type.
            $table->string('item_type');
            $table->unsignedBigInteger('item_id');

            // Harga dicatat saat item masuk keranjang; quantity adalah jumlah paket/item.
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2);

            $table->timestamps();

            // Mencegah barang yang sama tercatat dua kali
            $table->unique([
                'cart_id',
                'item_type',
                'item_id'
            ]);
        });
    }

    // Menghapus tabel detail keranjang
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
