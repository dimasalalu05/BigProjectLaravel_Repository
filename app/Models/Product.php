<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Kolom yang boleh diisi untuk data simulasi produk.
    protected $fillable = [
        'name',
        'price',
        'stock',
        'mitra_id',
    ];

    // Menentukan tipe data harga dan stok.
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'mitra_id' => 'integer',
    ];
}
