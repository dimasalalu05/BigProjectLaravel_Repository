<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'kode_invoice',
        'order_number',
        'user_id',
        'nama_pembeli',
        'no_hp',
        'alamat_pengiriman',
        'recipient_name',
        'phone_number',
        'shipping_address',
        'subtotal',
        'shipping_cost',
        'total_amount',
        'total_harga',
        'status',
        'notes',
    ];

    // Mengatur tipe data nominal pesanan
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'total_harga' => 'decimal:2',
        ];
    }

    // Relasi pesanan dengan pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Satu pesanan memiliki beberapa baris detail produk atau paket bundling.
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relasi pesanan dengan pembayaran
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
