<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        // Rating distribution realistis
        // 40% bintang 5, 30% bintang 4, 20% bintang 3, 10% bintang 1-2
        $weightedRatings = array_merge(
            array_fill(0, 40, 5),
            array_fill(0, 30, 4),
            array_fill(0, 20, 3),
            array_fill(0, 5, 2),
            array_fill(0, 5, 1)
        );
        $rating = $this->faker->randomElement($weightedRatings);

        $comments = [
            5 => ['Produk sangat bagus!', 'Mantap, sesuai ekspektasi.', 'Recommended banget!'],
            4 => ['Bagus, cuma pengiriman agak lama.', 'Lumayan oke untuk harganya.', 'Cukup puas.'],
            3 => ['Standar saja.', 'Kualitas biasa saja, agak kecewa.', 'Tidak sesuai deskripsi.'],
            2 => ['Kurang memuaskan.', 'Kualitas mengecewakan.', 'Tidak sesuai foto.'],
            1 => ['Sangat kecewa.', 'Produk tidak sesuai sama sekali.', 'Tidak recommended.'],
        ];

        return [
            'user_id'    => User::inRandomOrder()->value('id'),
            'product_id' => Product::inRandomOrder()->value('id'),
            'rating'     => $rating,
            'comment'    => $this->faker->boolean(80)
                ? $this->faker->randomElement($comments[$rating])
                : null,
        ];
    }
}
