<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel pesanan
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Relasi pengguna
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Nomor pesanan
            $table->string('kode_invoice')->unique();
            $table->string('order_number')->nullable()->unique();

            // Data pembeli
            $table->string('nama_pembeli');
            $table->string('no_hp');
            $table->text('alamat_pengiriman');

            // Data checkout
            $table->string('recipient_name')->nullable();
            $table->string('phone_number')->nullable();
            $table->text('shipping_address')->nullable();

            // Referensi langsung katalog; alur checkout saat ini menyimpan detail di order_items.
            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();

            $table->foreignId('bundle_id')
                ->nullable()
                ->constrained('bundles')
                ->nullOnDelete();

            // Informasi harga dan jumlah
            $table->integer('qty')->default(1);
            $table->integer('total_harga');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);

            // Status dan catatan pesanan
            $table->enum('status', [
                'pending',
                'diproses',
                'dikirim',
                'selesai'
            ])->default('pending');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    // Menghapus tabel pesanan
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
