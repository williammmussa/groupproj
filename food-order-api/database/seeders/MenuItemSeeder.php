<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pizza Palace Menu
        $pizzaPalaceItems = [
            ['name' => 'Margherita Pizza', 'description' => 'Classic cheese pizza with basil', 'price' => 12.99, 'category' => 'Pizza', 'preparation_time' => 15, 'is_available' => true],
            ['name' => 'Pepperoni Pizza', 'description' => 'Loaded with pepperoni', 'price' => 14.99, 'category' => 'Pizza', 'preparation_time' => 15, 'is_available' => true],
            ['name' => 'Vegetarian Pizza', 'description' => 'Fresh veggies and olive oil', 'price' => 13.99, 'category' => 'Pizza', 'preparation_time' => 15, 'is_available' => true],
            ['name' => 'Garlic Bread', 'description' => 'Crispy bread with garlic butter', 'price' => 4.99, 'category' => 'Appetizer', 'preparation_time' => 10, 'is_available' => true],
            ['name' => 'Caesar Salad', 'description' => 'Classic salad with romaine and parmesan', 'price' => 9.99, 'category' => 'Salad', 'preparation_time' => 5, 'is_available' => true],
        ];

        foreach ($pizzaPalaceItems as $item) {
            \App\Models\MenuItem::create(array_merge($item, ['restaurant_id' => 1]));
        }

        // Burger Barn Menu
        $burgerBarnItems = [
            ['name' => 'Classic Burger', 'description' => 'Juicy beef patty with cheese', 'price' => 9.99, 'category' => 'Burger', 'preparation_time' => 10, 'is_available' => true],
            ['name' => 'Double Deluxe Burger', 'description' => 'Two patties with bacon and egg', 'price' => 14.99, 'category' => 'Burger', 'preparation_time' => 12, 'is_available' => true],
            ['name' => 'Veggie Burger', 'description' => 'Plant-based patty with veggies', 'price' => 10.99, 'category' => 'Burger', 'preparation_time' => 10, 'is_available' => true],
            ['name' => 'French Fries', 'description' => 'Crispy golden fries', 'price' => 3.99, 'category' => 'Side', 'preparation_time' => 8, 'is_available' => true],
            ['name' => 'Onion Rings', 'description' => 'Golden crispy onion rings', 'price' => 4.99, 'category' => 'Side', 'preparation_time' => 7, 'is_available' => true],
            ['name' => 'Milkshake', 'description' => 'Creamy vanilla, chocolate, or strawberry', 'price' => 5.99, 'category' => 'Drink', 'preparation_time' => 3, 'is_available' => true],
        ];

        foreach ($burgerBarnItems as $item) {
            \App\Models\MenuItem::create(array_merge($item, ['restaurant_id' => 2]));
        }

        // Sushi Symphony Menu
        $sushiItems = [
            ['name' => 'California Roll', 'description' => 'Crab, avocado, cucumber', 'price' => 8.99, 'category' => 'Roll', 'preparation_time' => 10, 'is_available' => true],
            ['name' => 'Spicy Tuna Roll', 'description' => 'Spicy tuna with sriracha mayo', 'price' => 10.99, 'category' => 'Roll', 'preparation_time' => 10, 'is_available' => true],
            ['name' => 'Dragon Roll', 'description' => 'Eel, avocado, and cucumber', 'price' => 12.99, 'category' => 'Roll', 'preparation_time' => 12, 'is_available' => true],
            ['name' => 'Nigiri Set', 'description' => '6 pieces of assorted nigiri', 'price' => 15.99, 'category' => 'Nigiri', 'preparation_time' => 8, 'is_available' => true],
            ['name' => 'Miso Soup', 'description' => 'Traditional miso broth', 'price' => 3.99, 'category' => 'Soup', 'preparation_time' => 5, 'is_available' => true],
        ];

        foreach ($sushiItems as $item) {
            \App\Models\MenuItem::create(array_merge($item, ['restaurant_id' => 3]));
        }

        // Taco Fiesta Menu
        $tacoItems = [
            ['name' => 'Beef Tacos (3)', 'description' => 'Three seasoned beef tacos', 'price' => 7.99, 'category' => 'Tacos', 'preparation_time' => 8, 'is_available' => true],
            ['name' => 'Chicken Tacos (3)', 'description' => 'Three grilled chicken tacos', 'price' => 7.99, 'category' => 'Tacos', 'preparation_time' => 8, 'is_available' => true],
            ['name' => 'Fish Tacos (3)', 'description' => 'Three crispy fried fish tacos', 'price' => 8.99, 'category' => 'Tacos', 'preparation_time' => 10, 'is_available' => true],
            ['name' => 'Burrito Supreme', 'description' => 'Loaded with meat, beans, and cheese', 'price' => 9.99, 'category' => 'Burrito', 'preparation_time' => 10, 'is_available' => true],
            ['name' => 'Guacamole & Chips', 'description' => 'Fresh guac with tortilla chips', 'price' => 5.99, 'category' => 'Appetizer', 'preparation_time' => 5, 'is_available' => true],
            ['name' => 'Horchata', 'description' => 'Sweet rice milk drink', 'price' => 3.99, 'category' => 'Drink', 'preparation_time' => 2, 'is_available' => true],
        ];

        foreach ($tacoItems as $item) {
            \App\Models\MenuItem::create(array_merge($item, ['restaurant_id' => 4]));
        }

        // Thai Orchid Menu
        $thaiItems = [
            ['name' => 'Pad Thai', 'description' => 'Stir-fried rice noodles with shrimp', 'price' => 11.99, 'category' => 'Noodle', 'preparation_time' => 12, 'is_available' => true],
            ['name' => 'Green Curry', 'description' => 'Spicy green curry with chicken', 'price' => 12.99, 'category' => 'Curry', 'preparation_time' => 15, 'is_available' => true],
            ['name' => 'Tom Yum Soup', 'description' => 'Hot and sour soup with shrimp', 'price' => 10.99, 'category' => 'Soup', 'preparation_time' => 10, 'is_available' => true],
            ['name' => 'Spring Rolls', 'description' => 'Fresh rolls with peanut sauce', 'price' => 5.99, 'category' => 'Appetizer', 'preparation_time' => 8, 'is_available' => true],
            ['name' => 'Sticky Rice', 'description' => 'Sweet sticky rice with mango', 'price' => 6.99, 'category' => 'Dessert', 'preparation_time' => 5, 'is_available' => true],
        ];

        foreach ($thaiItems as $item) {
            \App\Models\MenuItem::create(array_merge($item, ['restaurant_id' => 5]));
        }
    }
}
