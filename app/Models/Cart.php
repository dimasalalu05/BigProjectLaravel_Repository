<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'status',
    ];

    // Relasi ke akun konsumen
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke seluruh barang dalam keranjang
    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    // Menghitung total harga keranjang
    public function getTotalAttribute(): float
    {
        return (float) $this->items->sum(function ($item) {
            return $item->subtotal;
        });
    }
}
