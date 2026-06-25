<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,          // 1. User dulu
            CategorySeeder::class,      // 2. Kategori
            ProductSeeder::class,       // 3. Produk (butuh kategori)
            UpdateProductSeeder::class, // 4. Update rating produk
            OrderSeeder::class,         // 5. Order (butuh produk & user)
        ]);
    }
}

$this->call([
    UserSeeder::class,
    CategorySeeder::class,
    ProductSeeder::class,
    UpdateProductSeeder::class,
    OrderSeeder::class,
    ReviewSeeder::class,   // tambah ini
]);
