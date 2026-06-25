<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik', 'slug' => 'elektronik'],
            ['name' => 'Fashion', 'slug' => 'fashion'],
            ['name' => 'Makanan & Minuman', 'slug' => 'makanan-minuman'],
            ['name' => 'Olahraga', 'slug' => 'olahraga'],
            ['name' => 'Otomotif', 'slug' => 'otomotif'],
            ['name' => 'Rumah Tangga', 'slug' => 'rumah-tangga'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name'      => $category['name'],
                'slug'      => $category['slug'],
                'is_active' => true,
            ]);
        }
    }
}
