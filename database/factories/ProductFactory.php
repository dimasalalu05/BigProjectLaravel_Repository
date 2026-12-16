<?php

namespace Database\Factories;

use App\Models\Mitra;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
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
            'mitra_id' => Mitra::query()->inRandomOrder()->value('id'),
            'category_id' => null,
            'nama_produk' => fake()->randomElement($namaProduk),
            'tingkat_kematangan' => fake()->randomElement([
                'mentah',
                'setengah_matang',
                'matang',
            ]),
            'masa_simpan' => fake()->randomElement([
                '1 hari',
                '2 hari',
                '3 hari',
                '5 hari',
                '7 hari',
            ]),
            'harga' => fake()->numberBetween(5000, 50000),
            'stok' => fake()->numberBetween(5, 100),
            'gambar' => null,
        ];
    }
}
