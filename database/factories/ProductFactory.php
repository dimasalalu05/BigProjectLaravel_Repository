<?php

namespace Database\Factories;

use App\Models\Mitra;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        // Daftar nama jajanan yang digunakan untuk data contoh
        $namaProduk = [
            'Getuk Lindri',
            'Klepon',
            'Onde-Onde',
            'Lemper',
            'Serabi',
            'Wajik',
            'Nagasari',
            'Kue Lapis',
            'Cenil',
            'Putri Ayu',
            'Dadar Gulung',
            'Wingko Babat',
            'Bakpia',
            'Pastel',
            'Risoles',
            'Lumpia',
            'Keripik Tempe',
            'Sale Pisang',
            'Opak Singkong',
            'Dodol',
        ];

        return [
            // Mengambil Mitra dan kategori secara acak
            'mitra_id' => Mitra::query()->inRandomOrder()->value('id'),
            'category_id' => Category::query()->inRandomOrder()->value('id'),

            // Mengisi data produk dengan nilai acak
            'nama_produk' => fake()->randomElement($namaProduk),

            // Menentukan tingkat kematangan produk
            'tingkat_kematangan' => fake()->randomElement([
                'mentah',
                'setengah_matang',
                'matang',
            ]),

            // Menentukan masa simpan produk
            'masa_simpan' => fake()->randomElement([
                '1 hari',
                '2 hari',
                '3 hari',
                '5 hari',
                '7 hari',
            ]),

            // Menentukan harga dan stok produk
            'harga' => fake()->numberBetween(5000, 50000),
            'stok' => fake()->numberBetween(5, 100),

            // Gambar dikosongkan untuk data contoh
            'gambar' => null,
        ];
    }
}
