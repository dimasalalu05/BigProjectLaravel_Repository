<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin untuk login kelompok
        User::create([
            'name' => 'Admin Kelompok',
            'email' => 'admin@jajanan.test',
            'password' => Hash::make('password123'),
        ]);

        $cat1 = Category::create([
            'nama_kategori' => 'Kerupuk & Olahan Mentah',
            'daerah_asal' => 'Purworejo',
            'deskripsi' => 'Jajanan mentah siap goreng',
        ]);

        $cat2 = Category::create([
            'nama_kategori' => 'Frozen & Setengah Matang',
            'daerah_asal' => 'Magelang',
            'deskripsi' => 'Olahan setengah matang tahan beku',
        ]);

        Product::create([
            'category_id' => $cat1->id,
            'nama_produk' => 'Rengginang Ketan Mentah (500gr)',
            'tingkat_kematangan' => 'mentah',
            'masa_simpan' => '6 Bulan suhu ruang',
            'harga' => 18000,
            'stok' => 50,
        ]);

        Product::create([
            'category_id' => $cat2->id,
            'nama_produk' => 'Geblek & Tempe Kemul Vakum (Isi 10)',
            'tingkat_kematangan' => 'setengah_matang',
            'masa_simpan' => '14 Hari freezer',
            'harga' => 15000,
            'stok' => 40,
        ]);

        Product::create([
            'category_id' => $cat1->id,
            'nama_produk' => 'Lanting Bumbu Bawang Matang (250gr)',
            'tingkat_kematangan' => 'matang',
            'masa_simpan' => '2 Bulan kemasan kedap',
            'harga' => 12000,
            'stok' => 60,
        ]);
    }
}
