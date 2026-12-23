<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Tabel pivot merekam produk penyusun tiap paket dan jumlah per produk.
    public function up(): void
    {
        Schema::create('bundle_product', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel bundles
            $table->foreignId('bundle_id')->constrained()->cascadeOnDelete();

            // Relasi ke tabel products
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            // Jumlah produk dalam satu bundling
            $table->integer('qty')->default(1);
        });
    }

    // Menghapus tabel penghubung
    public function down(): void
    {
        Schema::dropIfExists('bundle_product');
    }
};
