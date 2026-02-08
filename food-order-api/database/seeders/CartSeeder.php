<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create carts for users
        $carts = [
            ['user_id' => 2, 'restaurant_id' => 1],
            ['user_id' => 3, 'restaurant_id' => 2],
            ['user_id' => 4, 'restaurant_id' => 3],
        ];

        foreach ($carts as $cart) {
            $cartRecord = \App\Models\Cart::create($cart);

            // Add items to cart
            if ($cart['restaurant_id'] == 1) {
                \App\Models\CartItem::create([
                    'cart_id' => $cartRecord->id,
                    'menu_item_id' => 1, // Margherita Pizza
                    'quantity' => 2,
                    'price' => 12.99,
                    'special_instructions' => 'Extra basil please',
                ]);
                \App\Models\CartItem::create([
                    'cart_id' => $cartRecord->id,
                    'menu_item_id' => 4, // Garlic Bread
                    'quantity' => 1,
                    'price' => 4.99,
                    'special_instructions' => null,
                ]);
            } elseif ($cart['restaurant_id'] == 2) {
                \App\Models\CartItem::create([
                    'cart_id' => $cartRecord->id,
                    'menu_item_id' => 7, // Double Deluxe Burger
                    'quantity' => 1,
                    'price' => 14.99,
                    'special_instructions' => 'No onions',
                ]);
                \App\Models\CartItem::create([
                    'cart_id' => $cartRecord->id,
                    'menu_item_id' => 11, // Milkshake
                    'quantity' => 2,
                    'price' => 5.99,
                    'special_instructions' => 'Chocolate',
                ]);
            } elseif ($cart['restaurant_id'] == 3) {
                \App\Models\CartItem::create([
                    'cart_id' => $cartRecord->id,
                    'menu_item_id' => 14, // Dragon Roll
                    'quantity' => 1,
                    'price' => 12.99,
                    'special_instructions' => null,
                ]);
            }
        }
    }
}
