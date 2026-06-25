<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $elektronik = Category::where('slug', 'elektronik')->first();
        $fashion = Category::where('slug', 'fashion')->first();
        $makanan = Category::where('slug', 'makanan-minuman')->first();

        $products = [
            [
                'category_id' => $elektronik->id,
                'name'        => 'Laptop ASUS VivoBook 15',
                'slug'        => 'laptop-asus-vivobook-15',
                'price'       => 8500000,
                'stock'       => 10,
                'status'      => 'active',
                'is_featured' => false,
            ],
            [
                'category_id' => $elektronik->id,
                'name'        => 'Smartphone Samsung Galaxy A54',
                'slug'        => 'smartphone-samsung-galaxy-a54',
                'price'       => 4500000,
                'stock'       => 25,
                'status'      => 'active',
                'is_featured' => true,
            ],
            [
                'category_id' => $fashion->id,
                'name'        => 'Kaos Polos Premium Cotton',
                'slug'        => 'kaos-polos-premium-cotton',
                'price'       => 85000,
                'stock'       => 100,
                'status'      => 'active',
                'is_featured' => true,
            ],
            [
                'category_id' => $makanan->id,
                'name'        => 'Kopi Arabica Gayo 500g',
                'slug'        => 'kopi-arabica-gayo-500g',
                'price'       => 125000,
                'stock'       => 50,
                'status'      => 'active',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
