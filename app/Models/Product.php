<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'mitra_id',
        'category_id',
        'nama_produk',
        'tingkat_kematangan',
        'masa_simpan',
        'harga',
        'stok',
        'gambar',
    ];

    // Relasi produk dengan kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Satu produk dapat dimasukkan ke banyak paket; qty berasal dari tabel pivot.
    public function bundles()
    {
        return $this->belongsToMany(Bundle::class, 'bundle_product')
            ->withPivot('qty');
    }

    // Relasi produk dengan Mitra
    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }
}
