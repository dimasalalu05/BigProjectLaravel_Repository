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

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bundles()
    {
        return $this->belongsToMany(Bundle::class, 'bundle_product')
            ->withPivot('qty');
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }
}
