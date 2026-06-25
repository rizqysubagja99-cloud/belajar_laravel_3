<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        if (Product::count() === 0 || User::count() === 0) {
            $this->command->warn('Tidak ada produk/user! Jalankan ProductSeeder & UserSeeder dulu.');
            return;
        }

        $this->command->info('Membuat 1000 order beserta items...');
        $bar = $this->command->getOutput()->createProgressBar(1000);
        $bar->start();

        for ($i = 0; $i < 1000; $i++) {
            // Buat 1 order
            $order = Order::factory()->create();

            // Buat 1-5 items untuk order tersebut
            $items = OrderItem::factory()
                ->count(rand(1, 5))
                ->create(['order_id' => $order->id]);

            // Hitung ulang subtotal & total
            $subtotal = $items->sum('subtotal');
            $order->update([
                'subtotal' => $subtotal,
                'total'    => $subtotal + $order->shipping_cost - $order->discount,
            ]);

            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info('1000 order beserta order items berhasil dibuat.');
    }
}
