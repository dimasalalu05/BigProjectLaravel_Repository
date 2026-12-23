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
        // Membuat akun Mitra contoh
        $user = User::firstOrCreate(
            ['email' => 'mitra@jajanandaerah.test'],
            [
                'name' => 'Mitra Demo',
                'password' => Hash::make('password123'),
            ]
        );

        // Membuat profil toko Mitra
        $mitra = Mitra::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nama_toko' => 'Toko Jajanan Nusantara',
                'alamat' => 'Yogyakarta',
                'deskripsi' => 'Menyediakan berbagai jajanan tradisional khas daerah.',
            ]
        );

        // Menghubungkan produk yang belum memiliki Mitra
        Product::whereNull('mitra_id')->update([
            'mitra_id' => $mitra->id,
        ]);

        // Mengambil produk milik Mitra
        $products = $mitra->products()->get();

        // Membuat 20 produk jika Mitra belum memiliki produk
        if ($products->isEmpty()) {
            Product::factory()
                ->count(20)
                ->create([
                    'mitra_id' => $mitra->id,
                ]);

            $products = $mitra->products()->get();
        }

        // Buat paket contoh sekali saja, dan hanya jika tersedia minimal dua produk.
        if ($mitra->bundles()->doesntExist() && $products->count() >= 2) {
            $bundles = Bundle::factory()
                ->count(5)
                ->create([
                    'mitra_id' => $mitra->id,
                ]);

            // Pilih beberapa produk acak lalu simpan jumlahnya pada tabel pivot.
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
