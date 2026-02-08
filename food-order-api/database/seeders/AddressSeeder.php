<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $addresses = [
            // John Doe's addresses
            ['user_id' => 2, 'label' => 'Home', 'street_address' => '123 Oak Street', 'city' => 'Springfield', 'state' => 'IL', 'postal_code' => '62701', 'country' => 'USA', 'is_default' => true],
            ['user_id' => 2, 'label' => 'Work', 'street_address' => '456 Business Plaza', 'city' => 'Springfield', 'state' => 'IL', 'postal_code' => '62702', 'country' => 'USA', 'is_default' => false],

            // Jane Smith's addresses
            ['user_id' => 3, 'label' => 'Home', 'street_address' => '789 Maple Avenue', 'city' => 'Chicago', 'state' => 'IL', 'postal_code' => '60601', 'country' => 'USA', 'is_default' => true],
            ['user_id' => 3, 'label' => 'Gym', 'street_address' => '321 Fitness Lane', 'city' => 'Chicago', 'state' => 'IL', 'postal_code' => '60602', 'country' => 'USA', 'is_default' => false],

            // Robert Johnson's addresses
            ['user_id' => 4, 'label' => 'Home', 'street_address' => '555 Pine Road', 'city' => 'Peoria', 'state' => 'IL', 'postal_code' => '61602', 'country' => 'USA', 'is_default' => true],

            // Sarah Williams' addresses
            ['user_id' => 5, 'label' => 'Home', 'street_address' => '888 Elm Street', 'city' => 'Bloomington', 'state' => 'IL', 'postal_code' => '61701', 'country' => 'USA', 'is_default' => true],
            ['user_id' => 5, 'label' => 'Apartment', 'street_address' => '999 Cedar Circle', 'city' => 'Bloomington', 'state' => 'IL', 'postal_code' => '61702', 'country' => 'USA', 'is_default' => false],

            // Michael Brown's addresses
            ['user_id' => 6, 'label' => 'Home', 'street_address' => '222 Birch Boulevard', 'city' => 'Champaign', 'state' => 'IL', 'postal_code' => '61820', 'country' => 'USA', 'is_default' => true],
        ];

        foreach ($addresses as $address) {
            \App\Models\Address::create($address);
        }
    }
}
