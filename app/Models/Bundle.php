<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bundle extends Model
{
    protected $fillable = [
        'kode_bundle', 'nama_bundle', 'kategori_kematangan',
        'deskripsi', 'harga_bundle', 'stok', 'gambar'
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'bundle_product')
                    ->withPivot('qty');
    }
}
