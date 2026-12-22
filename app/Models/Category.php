<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    // Mass asigment
    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    // Satu kategori dapat memiliki banyak produk
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
