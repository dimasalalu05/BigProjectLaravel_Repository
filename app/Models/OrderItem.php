<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'item_type',
        'item_id',
        'item_name',
        'quantity',
        'unit_price',
        'subtotal',
        'mitra_id',
    ];

    // Detail pesanan menyimpan tipe/ID serta snapshot nama dan harga saat checkout.
    // Mengatur tipe data jumlah dan harga barang
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    // Relasi detail pesanan dengan pesanan utama
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi detail pesanan dengan Mitra
    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class);
    }
}
