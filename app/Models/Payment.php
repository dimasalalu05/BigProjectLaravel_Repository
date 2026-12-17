<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'payment_method',
        'amount',
        'payment_status',
        'transaction_code',
        'paid_at',
    ];

    // Mengatur tipe data nominal dan waktu pembayaran
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    // Relasi pembayaran dengan pesanan
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
