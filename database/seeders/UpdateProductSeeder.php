<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class UpdateProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::whereNull('rating')
            ->orWhere('rating', 0)
            ->get();

        foreach ($products as $product) {
            $fake = Product::factory()->make();
            $product->update([
                'rating'       => $fake->rating,
                'review_count' => $fake->review_count,
            ]);
        }

        $this->command->info("ProductSeeder: {$products->count()} produk berhasil diupdate rating & review_count-nya.");
    }
}
