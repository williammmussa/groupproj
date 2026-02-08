<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call seeders in proper dependency order
        $this->call([
            UserSeeder::class,
            RestaurantSeeder::class,
            MenuItemSeeder::class,
            AddressSeeder::class,
            CartSeeder::class,
            OrderSeeder::class,
            FavoriteSeeder::class,
        ]);
    }
}
