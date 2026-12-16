<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Mitra;
use App\Models\Product;
use App\Models\Bundle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoMitraSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat akun Mitra Demo
        $user = User::firstOrCreate(
            ['email' => 'mitra@jajanandaerah.test'],
            [
                'name' => 'Mitra Demo',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Membuat profil toko
        $mitra = Mitra::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nama_toko' => 'Toko Jajanan Nusantara',
                'alamat' => 'Yogyakarta',
                'deskripsi' => 'Menyediakan berbagai jajanan tradisional khas daerah.',
            ]
        );

        // 3. Menghubungkan produk lama ke Mitra Demo
        Product::whereNull('mitra_id')->update([
            'mitra_id' => $mitra->id,
        ]);

        // 4. Mengambil produk milik Mitra Demo
        $products = $mitra->products()->get();

        // Jika belum ada produk, buat 20 produk tambahan
        if ($products->isEmpty()) {
            Product::factory()
                ->count(20)
                ->create([
                    'mitra_id' => $mitra->id,
                ]);

            $products = $mitra->products()->get();
        }

        // 5. Membuat 5 paket bundling jika belum ada
        if ($mitra->bundles()->doesntExist() && $products->count() >= 2) {
            $bundles = Bundle::factory()
                ->count(5)
                ->create([
                    'mitra_id' => $mitra->id,
                ]);

            // 6. Mengisi setiap bundling dengan 2-4 produk
            foreach ($bundles as $bundle) {
                $jumlahProduk = min(rand(2, 4), $products->count());

                $selectedProducts = $products->random($jumlahProduk);

                $syncData = [];

                foreach ($selectedProducts as $product) {
                    $syncData[$product->id] = [
                        'qty' => rand(1, 3),
                    ];
                }

                $bundle->products()->sync($syncData);
            }
        }
    }
}
