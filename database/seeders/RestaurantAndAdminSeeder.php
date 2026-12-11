<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RestaurantAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        $restaurant = Restaurant::firstOrCreate(
            ['name' => 'Demo Restaurant'],
            ['address' => 'Main Street', 'phone' => '0300-0000000']
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@restaurant.test'],
            [
                'restaurant_id' => $restaurant->id,
                'name' => 'Restaurant Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $admin->assignRole('admin');
    }
}