<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel produk
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Relasi kategori produk
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            // Relasi produk dengan Mitra
            $table->foreignId('mitra_id')
                ->nullable()
                ->constrained('mitras')
                ->nullOnDelete();

            $table->string('nama_produk');
            $table->enum('tingkat_kematangan', [
                'mentah',
                'setengah_matang',
                'matang'
            ]);
            $table->string('masa_simpan')->nullable();
            $table->integer('harga');
            $table->integer('stok')->default(0);
            $table->string('gambar')->nullable();

            $table->timestamps();
        });
    }

    // Menghapus tabel produk
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
