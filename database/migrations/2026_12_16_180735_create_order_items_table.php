<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel detail pesanan
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel pesanan
            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            // Tipe dan ID katalog membedakan produk dengan paket tanpa FK ganda.
            $table->string('item_type');
            $table->unsignedBigInteger('item_id');

            // Snapshot ini menjaga rincian transaksi walau data katalog berubah nanti.
            $table->string('item_name');
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('subtotal', 12, 2);

            // Relasi ke Mitra pemilik barang
            $table->foreignId('mitra_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    // Menghapus tabel detail pesanan
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
