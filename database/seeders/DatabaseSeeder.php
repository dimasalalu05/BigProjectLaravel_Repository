<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Menjalankan seluruh seeder aplikasi.
     */
    public function run(): void
    {
        // Membuat akun pengguna untuk kebutuhan pengujian.
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Memasukkan data simulasi produk dan bundling.
        $this->call([
            DemoCatalogSeeder::class,
        ]);
    }
}
