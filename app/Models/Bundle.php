<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bundle extends Model
{
    use HasFactory;

    // Kolom paket yang boleh diisi melalui proses simpan dan update.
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

    // Isi paket berada di tabel penghubung; qty menyimpan jumlah tiap produk.
    public function products()
    {
        return $this->belongsToMany(Product::class, 'bundle_product')
            ->withPivot('qty');
    }

    // Setiap paket dimiliki satu Mitra melalui kolom mitra_id.
    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }
}
