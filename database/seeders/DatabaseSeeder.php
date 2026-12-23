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
        // Membuat akun admin
        User::updateOrCreate(
            ['email' => 'admin@jajanan.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
            ]
        );

        // Data kategori makanan
        $daftarKategori = [
            'Kerupuk',
            'Keripik',
            'Kue Tradisional',
            'Camilan',
            'Makanan Tradisional',
        ];

        $categories = [];

        // Menyimpan kategori ke database
        foreach ($daftarKategori as $nama) {
            $categories[$nama] = Category::updateOrCreate(
                ['nama_kategori' => $nama],
                ['deskripsi' => 'Aneka produk ' . strtolower($nama) . '.']
            );
        }

        // Data produk contoh
        $products = [
            [
                'category_id' => $categories['Kerupuk']->id,
                'nama_produk' => 'Rengginang Ketan Mentah',
                'tingkat_kematangan' => 'mentah',
                'masa_simpan' => '6 Bulan suhu ruang',
                'harga' => 18000,
                'stok' => 50,
                'gambar' => 'products/download.jpeg',
            ],
            [
                'category_id' => $categories['Keripik']->id,
                'nama_produk' => 'Lanting Singkong Original',
                'tingkat_kematangan' => 'matang',
                'masa_simpan' => '3 Bulan kemasan kedap udara',
                'harga' => 15000,
                'stok' => 40,
                'gambar' => 'products/download.jpeg',
            ],
            [
                'category_id' => $categories['Camilan']->id,
                'nama_produk' => 'Geblek Mentah',
                'tingkat_kematangan' => 'mentah',
                'masa_simpan' => '2 Hari suhu ruang',
                'harga' => 12000,
                'stok' => 35,
                'gambar' => 'products/download.jpeg',
            ],
            [
                'category_id' => $categories['Makanan Tradisional']->id,
                'nama_produk' => 'Clorot Khas Purworejo',
                'tingkat_kematangan' => 'matang',
                'masa_simpan' => '2 Hari suhu ruang',
                'harga' => 10000,
                'stok' => 25,
                'gambar' => 'products/download.jpeg',
            ],
            [
                'category_id' => $categories['Kue Tradisional']->id,
                'nama_produk' => 'Getuk Trio Magelang',
                'tingkat_kematangan' => 'matang',
                'masa_simpan' => '3 Hari suhu ruang',
                'harga' => 25000,
                'stok' => 30,
                'gambar' => 'products/download.jpeg',
            ],
            [
                'category_id' => $categories['Camilan']->id,
                'nama_produk' => 'Tempe Kemul Setengah Matang',
                'tingkat_kematangan' => 'setengah_matang',
                'masa_simpan' => '7 Hari freezer',
                'harga' => 18000,
                'stok' => 30,
                'gambar' => 'products/download.jpeg',
            ],
            [
                'category_id' => $categories['Makanan Tradisional']->id,
                'nama_produk' => 'Tape Ketan Magelang',
                'tingkat_kematangan' => 'matang',
                'masa_simpan' => '5 Hari lemari pendingin',
                'harga' => 20000,
                'stok' => 20,
                'gambar' => 'products/download.jpeg',
            ],
            [
                'category_id' => $categories['Keripik']->id,
                'nama_produk' => 'Keripik Getuk',
                'tingkat_kematangan' => 'matang',
                'masa_simpan' => '3 Bulan kemasan kedap udara',
                'harga' => 16000,
                'stok' => 45,
                'gambar' => 'products/download.jpeg',
            ],
        ];

        // Menambahkan produk ke database
        foreach ($products as $product) {
            Product::updateOrCreate(
                ['nama_produk' => $product['nama_produk']],
                $product
            );
        }

        // Seeder Mitra juga membuat data contoh paket dan menghubungkannya ke produk.
        $this->call([
            DemoMitraSeeder::class,
        ]);
    }
}
