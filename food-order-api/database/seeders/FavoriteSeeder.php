<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FavoriteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Add favorite restaurants
        $favoriteRestaurants = [
            ['user_id' => 2, 'restaurant_id' => 1],
            ['user_id' => 2, 'restaurant_id' => 4],
            ['user_id' => 3, 'restaurant_id' => 2],
            ['user_id' => 3, 'restaurant_id' => 3],
            ['user_id' => 4, 'restaurant_id' => 5],
            ['user_id' => 5, 'restaurant_id' => 1],
            ['user_id' => 5, 'restaurant_id' => 2],
        ];

        foreach ($favoriteRestaurants as $favorite) {
            \App\Models\FavoriteRestaurant::create($favorite);
        }

        // Add favorite dishes
        $favoriteDishes = [
            ['user_id' => 2, 'menu_item_id' => 1],  // John likes Margherita Pizza
            ['user_id' => 2, 'menu_item_id' => 2],  // John likes Pepperoni Pizza
            ['user_id' => 3, 'menu_item_id' => 7],  // Jane likes Double Deluxe Burger
            ['user_id' => 3, 'menu_item_id' => 11], // Jane likes Milkshake
            ['user_id' => 4, 'menu_item_id' => 14], // Robert likes Dragon Roll
            ['user_id' => 4, 'menu_item_id' => 15], // Robert likes Nigiri Set
            ['user_id' => 5, 'menu_item_id' => 19], // Sarah likes Beef Tacos
            ['user_id' => 5, 'menu_item_id' => 23], // Sarah likes Pad Thai
        ];

        foreach ($favoriteDishes as $favorite) {
            \App\Models\FavoriteDish::create($favorite);
        }
    }
}
