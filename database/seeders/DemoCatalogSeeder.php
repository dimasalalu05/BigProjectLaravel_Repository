<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // Data contoh produk untuk pengujian keranjang.
        DB::table('products')->insert([
            [
                'name' => 'Lapis Legit',
                'price' => 10000,
                'stock' => 20,
                'mitra_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sosis Chop',
                'price' => 25000,
                'stock' => 15,
                'mitra_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Roti Jordan',
                'price' => 9000,
                'stock' => 10,
                'mitra_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Data contoh paket bundling untuk pengujian.
        DB::table('bundles')->insert([
            [
                'name' => 'Paket Jajanan Nusantara',
                'price' => 45000,
                'stock' => 10,
                'mitra_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Paket Camilan Daerah',
                'price' => 55000,
                'stock' => 8,
                'mitra_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
