<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    private static int $counter = 1;

    public function definition(): array
    {
        $status = $this->faker->randomElement(
            ['pending', 'processing', 'shipped', 'delivered', 'cancelled']
        );
        $shippingCost = $this->faker->randomElement([0, 9000, 15000, 25000, 35000]);
        $discount = $this->faker->randomElement([0, 9000, 15000, 25000, 35000]);

        $paidAt = in_array($status, ['processing', 'shipped', 'delivered'])
            ? $this->faker->dateTimeBetween('-6 months', '-1 week')
            : null;
        $shippedAt = in_array($status, ['shipped', 'delivered'])
            ? $this->faker->dateTimeBetween($paidAt ?? '-5 months', 'now')
            : null;

        return [
            'user_id'       => User::query()->inRandomOrder()->value('id'),
            'order_number'  => 'ORD-' . date('Ymd') . '-' . str_pad((string) self::$counter++, 4, '0', STR_PAD_LEFT),
            'status'        => $status,
            'subtotal'      => 0, // dihitung ulang di afterCreating
            'shipping_cost' => $shippingCost,
            'discount'      => $discount,
            'total'         => 0, // dihitung ulang di afterCreating
            'notes'         => $this->faker->boolean(20) ? $this->faker->sentence() : null,
            'paid_at'       => $paidAt,
            'shipped_at'    => $shippedAt,
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (\App\Models\Order $order) {
            // Setiap order otomatis dibuatkan 1-5 item
            \App\Models\OrderItem::factory()
                ->count(rand(1, 5))
                ->for($order)
                ->create();

            // Hitung ulang subtotal & total berdasarkan item yang baru dibuat
            $subtotal = $order->items()->sum('subtotal');
            $order->update([
                'subtotal' => $subtotal,
                'total'    => $subtotal + $order->shipping_cost - $order->discount,
            ]);
        });
    }
}
