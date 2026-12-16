<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BundleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_bundle' => fake()->unique()->bothify('BDL-####'),
            'nama_bundle' => fake()->randomElement([
                'Paket Jajanan Tradisional',
                'Paket Camilan Khas Daerah',
                'Paket Jajanan Nusantara',
                'Paket Oleh-Oleh',
                'Paket Camilan Keluarga',
            ]),
            'kategori_kematangan' => fake()->randomElement([
                'mentah',
                'setengah_matang',
                'matang',
                'campuran',
            ]),
            'deskripsi' => fake()->sentence(12),
            'harga_bundle' => fake()->numberBetween(25000, 100000),
            'stok' => fake()->numberBetween(5, 30),
            'gambar' => fake()->randomElement([
                'bundles/paket-1.jpeg',
                'bundles/paket-2.jpeg',
                'bundles/paket-3.jpeg',
                'bundles/paket-4.jpeg',
                'bundles/paket-5.jpeg',
            ]),
        ];
    }
}
