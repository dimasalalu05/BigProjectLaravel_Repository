<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Tabel utama menyimpan identitas, harga, stok, gambar, dan pemilik paket.
    public function up(): void
    {
        Schema::create('bundles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mitra_id')
                ->nullable()
                ->constrained('mitras')
                ->cascadeOnDelete();

            $table->string('kode_bundle')->unique();
            $table->string('nama_bundle');
            $table->enum('kategori_kematangan', [
                'mentah',
                'setengah_matang',
                'matang',
                'campuran'
            ]);
            $table->text('deskripsi')->nullable();
            $table->integer('harga_bundle');
            $table->integer('stok')->default(0);
            $table->string('gambar')->nullable();

            $table->timestamps();
        });
    }

    // Menghapus tabel paket bundling
    public function down(): void
    {
        Schema::dropIfExists('bundles');
    }
};
