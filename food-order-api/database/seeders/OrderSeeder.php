<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = ['pending', 'confirmed', 'preparing', 'out_for_delivery', 'delivered'];

        // Create orders for different users
        $orders = [
            [
                'user_id' => 2,
                'restaurant_id' => 1,
                'address_id' => 1,
                'status' => 'delivered',
                'subtotal' => 25.98,
                'delivery_charge' => 3.00,
                'tax' => 2.31,
                'total' => 31.29,
                'order_number' => 'ORD-' . date('YmdHis') . '001',
                'delivered_at' => now()->subDays(5),
            ],
            [
                'user_id' => 3,
                'restaurant_id' => 2,
                'address_id' => 3,
                'status' => 'delivered',
                'subtotal' => 40.97,
                'delivery_charge' => 3.00,
                'tax' => 3.71,
                'total' => 47.68,
                'order_number' => 'ORD-' . date('YmdHis') . '002',
                'delivered_at' => now()->subDays(3),
            ],
            [
                'user_id' => 4,
                'restaurant_id' => 3,
                'address_id' => 5,
                'status' => 'preparing',
                'subtotal' => 12.99,
                'delivery_charge' => 3.00,
                'tax' => 1.28,
                'total' => 17.27,
                'order_number' => 'ORD-' . date('YmdHis') . '003',
                'delivered_at' => null,
            ],
            [
                'user_id' => 2,
                'restaurant_id' => 4,
                'address_id' => 2,
                'status' => 'confirmed',
                'subtotal' => 23.97,
                'delivery_charge' => 3.00,
                'tax' => 2.16,
                'total' => 29.13,
                'order_number' => 'ORD-' . date('YmdHis') . '004',
                'delivered_at' => null,
            ],
            [
                'user_id' => 5,
                'restaurant_id' => 5,
                'address_id' => 6,
                'status' => 'out_for_delivery',
                'subtotal' => 22.98,
                'delivery_charge' => 3.00,
                'tax' => 2.08,
                'total' => 28.06,
                'order_number' => 'ORD-' . date('YmdHis') . '005',
                'delivered_at' => null,
            ],
        ];

        foreach ($orders as $order) {
            $orderRecord = \App\Models\Order::create($order);

            // Add order items based on restaurant
            if ($order['restaurant_id'] == 1) {
                \App\Models\OrderItem::create([
                    'order_id' => $orderRecord->id,
                    'menu_item_id' => 1,
                    'quantity' => 2,
                    'price' => 12.99,
                    'special_instructions' => 'Extra basil',
                ]);
                \App\Models\OrderItem::create([
                    'order_id' => $orderRecord->id,
                    'menu_item_id' => 4,
                    'quantity' => 1,
                    'price' => 4.99,
                    'special_instructions' => null,
                ]);
            }

            // Create payment record
            \App\Models\Payment::create([
                'order_id' => $orderRecord->id,
                'stripe_payment_id' => 'pi_' . uniqid(),
                'amount' => $order['total'],
                'status' => ($order['status'] == 'pending') ? 'pending' : 'completed',
                'error_message' => null,
            ]);
        }
    }
}
