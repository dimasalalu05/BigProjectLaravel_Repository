<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel keranjang belanja
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();

            // Relasi keranjang dengan pengguna
            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            // Status keranjang
            $table->string('status')->default('aktif');

            $table->timestamps();
        });
    }

    // Menghapus tabel keranjang
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
