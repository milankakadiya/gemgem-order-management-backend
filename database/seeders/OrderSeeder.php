<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $sampleOrders = [
            [
                'customer_name' => 'John Doe',
                'item_name' => 'Diamond Engagement Ring',
                'price' => 2599.99,
                'status' => 'pending'
            ],
            [
                'customer_name' => 'Jane Smith',
                'item_name' => 'Pearl Necklace Set',
                'price' => 899.50,
                'status' => 'paid'
            ],
            [
                'customer_name' => 'Mike Johnson',
                'item_name' => 'Gold Bracelet',
                'price' => 1299.00,
                'status' => 'cancelled'
            ]
        ];

        foreach ($sampleOrders as $order) {
            Order::create($order);
        }

        Order::factory()
            ->count(10)
            ->pending()
            ->create();

        Order::factory()
            ->count(5)
            ->paid()
            ->create();
    }
}
