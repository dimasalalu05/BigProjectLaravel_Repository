<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cart_id')
                ->constrained('carts')
                ->cascadeOnDelete();

            // Bisa menyimpan produk atau paket bundling
            $table->string('item_type');
            $table->unsignedBigInteger('item_id');

            $table->unsignedInteger('quantity')->default(1);

            $table->decimal('unit_price', 12, 2);

            $table->timestamps();

            $table->unique(
                ['cart_id', 'item_type', 'item_id'],
                'cart_items_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
