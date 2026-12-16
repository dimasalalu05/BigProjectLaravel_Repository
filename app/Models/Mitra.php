<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    protected $fillable = [
        'user_id',
        'nama_toko',
        'alamat',
        'deskripsi',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function bundles()
    {
        return $this->hasMany(Bundle::class);
    }

    // Relasi detail pesanan Mitra
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
