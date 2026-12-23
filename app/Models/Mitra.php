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

    // Relasi Mitra dengan pengguna
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi Mitra dengan produk
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Daftar semua paket bundling yang dibuat dan dimiliki Mitra ini.
    public function bundles()
    {
        return $this->hasMany(Bundle::class);
    }

    // Relasi Mitra dengan detail pesanan
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
