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
        // Akun admin
        User::updateOrCreate(
            ['email' => 'admin@jajanan.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
            ]
        );

        // Daftar kabupaten di Jawa Tengah
        $kabupaten = [
            'Banjarnegara',
            'Banyumas',
            'Batang',
            'Blora',
            'Boyolali',
            'Brebes',
            'Cilacap',
            'Demak',
            'Grobogan',
            'Jepara',
            'Karanganyar',
            'Kebumen',
            'Kendal',
            'Klaten',
            'Kudus',
            'Magelang',
            'Pati',
            'Pekalongan',
            'Pemalang',
            'Purbalingga',
            'Purworejo',
            'Rembang',
            'Semarang',
            'Sragen',
            'Sukoharjo',
            'Tegal',
            'Temanggung',
            'Wonogiri',
            'Wonosobo',
        ];

        // Nama kategori lama yang perlu dipertahankan ID-nya
        $kategoriLama = [
            'Purworejo' => 'Olahan Khas Purworejo',
            'Magelang' => 'Olahan Khas Magelang',
        ];

        $categories = [];

        foreach ($kabupaten as $nama) {
            $category = Category::where('nama_kategori', $nama)->first();

            if (!$category && isset($kategoriLama[$nama])) {
                $category = Category::where(
                    'nama_kategori',
                    $kategoriLama[$nama]
                )->first();
            }

            if (!$category) {
                $category = new Category();
            }

            $category->nama_kategori = $nama;
            $category->deskripsi = 'Aneka jajanan khas daerah ' . $nama . '.';
            $category->save();

            $categories[$nama] = $category;
        }

        // Contoh produk
        $products = [
            [
                'category_id' => $categories['Purworejo']->id,
                'nama_produk' => 'Rengginang Ketan Mentah',
                'tingkat_kematangan' => 'mentah',
                'masa_simpan' => '6 Bulan suhu ruang',
                'harga' => 18000,
                'stok' => 50,
                'gambar' => 'products/download.jpeg',
            ],
            [
                'category_id' => $categories['Purworejo']->id,
                'nama_produk' => 'Lanting Singkong Original',
                'tingkat_kematangan' => 'matang',
                'masa_simpan' => '3 Bulan kemasan kedap udara',
                'harga' => 15000,
                'stok' => 40,
                'gambar' => 'products/download.jpeg',
            ],
            [
                'category_id' => $categories['Purworejo']->id,
                'nama_produk' => 'Geblek Mentah',
                'tingkat_kematangan' => 'mentah',
                'masa_simpan' => '2 Hari suhu ruang',
                'harga' => 12000,
                'stok' => 35,
                'gambar' => 'products/download.jpeg',
            ],
            [
                'category_id' => $categories['Purworejo']->id,
                'nama_produk' => 'Clorot Khas Purworejo',
                'tingkat_kematangan' => 'matang',
                'masa_simpan' => '2 Hari suhu ruang',
                'harga' => 10000,
                'stok' => 25,
                'gambar' => 'products/download.jpeg',
            ],
            [
                'category_id' => $categories['Magelang']->id,
                'nama_produk' => 'Getuk Trio Magelang',
                'tingkat_kematangan' => 'matang',
                'masa_simpan' => '3 Hari suhu ruang',
                'harga' => 25000,
                'stok' => 30,
                'gambar' => 'products/download.jpeg',
            ],
            [
                'category_id' => $categories['Magelang']->id,
                'nama_produk' => 'Tempe Kemul Setengah Matang',
                'tingkat_kematangan' => 'setengah_matang',
                'masa_simpan' => '7 Hari freezer',
                'harga' => 18000,
                'stok' => 30,
                'gambar' => 'products/download.jpeg',
            ],
            [
                'category_id' => $categories['Magelang']->id,
                'nama_produk' => 'Tape Ketan Magelang',
                'tingkat_kematangan' => 'matang',
                'masa_simpan' => '5 Hari lemari pendingin',
                'harga' => 20000,
                'stok' => 20,
                'gambar' => 'products/download.jpeg',
            ],
            [
                'category_id' => $categories['Magelang']->id,
                'nama_produk' => 'Keripik Getuk',
                'tingkat_kematangan' => 'matang',
                'masa_simpan' => '3 Bulan kemasan kedap udara',
                'harga' => 16000,
                'stok' => 45,
                'gambar' => 'products/download.jpeg',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                [
                    'category_id' => $product['category_id'],
                    'nama_produk' => $product['nama_produk'],
                ],
                $product
            );
        }

        // Data Mitra dan paket bundling contoh
        $this->call([
            DemoMitraSeeder::class,
        ]);
    }
}
