<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BundleFactory extends Factory
{
    public function definition(): array
    {
        // Data paket contoh untuk seeder dan pengujian; produk penyusunnya dihubungkan terpisah.
        return [
            // Membuat kode bundling secara acak dan unik
            'kode_bundle' => fake()->unique()->bothify('BDL-####'),

            // Memilih nama paket bundling secara acak
            'nama_bundle' => fake()->randomElement([
                'Paket Jajanan Tradisional',
                'Paket Camilan Khas Daerah',
                'Paket Jajanan Nusantara',
                'Paket Oleh-Oleh',
                'Paket Camilan Keluarga',
            ]),

            // Menentukan tingkat kematangan isi paket
            'kategori_kematangan' => fake()->randomElement([
                'mentah',
                'setengah_matang',
                'matang',
                'campuran',
            ]),

            // Membuat deskripsi paket secara acak
            'deskripsi' => fake()->sentence(12),

            // Menentukan harga paket antara Rp25.000 sampai Rp100.000
            'harga_bundle' => fake()->numberBetween(25000, 100000),

            // Menentukan stok paket secara acak
            'stok' => fake()->numberBetween(5, 30),

            // Memilih gambar paket yang tersedia
            'gambar' => fake()->randomElement([
                'bundles/paket.jpeg',
                'bundles/paket.jpeg',
                'bundles/paket.jpeg',
                'bundles/paket.jpeg',
                'bundles/paket.jpeg',
            ]),
        ];
    }
}
