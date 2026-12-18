<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bundle extends Model
{
    use HasFactory;

    protected $fillable = [
        'mitra_id',
        'kode_bundle',
        'nama_bundle',
        'kategori_kematangan',
        'deskripsi',
        'harga_bundle',
        'stok',
        'gambar',
    ];

    // Relasi paket bundling dengan produk
    public function products()
    {
        return $this->belongsToMany(Product::class, 'bundle_product')
            ->withPivot('qty');
    }

    // Relasi paket bundling dengan Mitra
    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }
}
