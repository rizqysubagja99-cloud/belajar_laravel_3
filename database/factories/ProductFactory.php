<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id'  => Category::query()->inRandomOrder()->value('id'),
            'name'         => ucwords($this->faker->unique()->words((int) rand(2, 4), true)),
            'slug'         => Str::slug($this->faker->unique()->words(3, true)) . '-' . $this->faker->unique()->randomNumber(6),
            'price'        => $this->faker->randomFloat(2, 10000, 5000000),
            'stock'        => $this->faker->numberBetween(0, 500),
            'description'  => $this->faker->paragraphs(3, true),
            'status'       => $this->faker->randomElement(['active', 'inactive', 'draft']),
            'is_featured'  => $this->faker->boolean(20), // 20% kemungkinan true
            'rating'       => $this->faker->randomFloat(2, 0, 5),
            'review_count' => $this->faker->numberBetween(0, 10000),
        ];
    }

    // State: produk aktif saja
    public function active(): static
    {
        return $this->state([
            'status' => 'active',
            'stock'  => rand(10, 100),
        ]);
    }
}
