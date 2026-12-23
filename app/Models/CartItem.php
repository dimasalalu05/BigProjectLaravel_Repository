<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'item_type',
        'item_id',
        'quantity',
        'unit_price',
    ];

    // item_type + item_id menunjuk ke produk atau paket tanpa foreign key khusus.
    // Mengatur tipe data jumlah dan harga barang
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
        ];
    }

    // Relasi detail barang dengan keranjang
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }
}
