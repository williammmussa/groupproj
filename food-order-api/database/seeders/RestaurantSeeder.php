<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $restaurants = [
            [
                'name' => 'Pizza Palace',
                'description' => 'Authentic Italian pizzas with fresh ingredients and traditional recipes.',
                'cuisine_type' => 'Italian',
                'phone' => '5550001',
                'email' => 'pizzapalace@example.com',
                'address' => '123 Main St, Downtown',
                'image_url' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47',
                'is_active' => true,
                'user_id' => 6,
            ],
            [
                'name' => 'Burger Barn',
                'description' => 'Premium burgers made with organic beef and gourmet toppings.',
                'cuisine_type' => 'American',
                'phone' => '5550002',
                'email' => 'burgerbarn@example.com',
                'address' => '456 Park Ave, Midtown',
                'image_url' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd',
                'is_active' => true,
                'user_id' => 7,
            ],
            [
                'name' => 'Sushi Symphony',
                'description' => 'Fresh, authentic Japanese sushi and specialty rolls.',
                'cuisine_type' => 'Japanese',
                'phone' => '5550003',
                'email' => 'sushisymphony@example.com',
                'address' => '789 Ocean Blvd, Waterfront',
                'image_url' => 'https://images.unsplash.com/photo-1579584425555-c3ce17fd4351',
                'is_active' => true,
                'user_id' => 8,
            ],
            [
                'name' => 'Taco Fiesta',
                'description' => 'Delicious Mexican street tacos with authentic flavors.',
                'cuisine_type' => 'Mexican',
                'phone' => '5550004',
                'email' => 'tacofiesta@example.com',
                'address' => '321 Sunset Rd, Westside',
                'image_url' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47',
                'is_active' => true,
                'user_id' => 9,
            ],
            [
                'name' => 'Thai Orchid',
                'description' => 'Aromatic Thai cuisine with perfect spice balance.',
                'cuisine_type' => 'Thai',
                'phone' => '5550005',
                'email' => 'thaiorchid@example.com',
                'address' => '555 Eastern Ave, Northside',
                'image_url' => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e4313',
                'is_active' => true,
                'user_id' => 6,
            ],
        ];

        foreach ($restaurants as $restaurant) {
            \App\Models\Restaurant::create($restaurant);
        }
    }
}
