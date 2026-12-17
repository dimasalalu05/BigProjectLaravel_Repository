<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel Mitra
    public function up(): void
    {
        Schema::create('mitras', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel User
            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('nama_toko');
            $table->string('alamat');
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();

            $table->timestamps();
        });
    }

    // Menghapus tabel Mitra
    public function down(): void
    {
        Schema::dropIfExists('mitras');
    }
};
