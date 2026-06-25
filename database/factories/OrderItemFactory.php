<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    public function definition(): array
    {
        $product = Product::query()->inRandomOrder()->first();
        $quantity = $this->faker->numberBetween(1, 5);
        $price = $product->price;

        return [
            // order_id otomatis terisi lewat ->for($order) yang dipanggil dari OrderFactory
            'product_id' => $product->id,
            'quantity'   => $quantity,
            'unit_price' => $price,
            'subtotal'   => $quantity * $price,
        ];
    }
}
