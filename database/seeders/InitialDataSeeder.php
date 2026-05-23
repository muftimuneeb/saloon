<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@salon.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Basic Services
        Service::create(['name' => 'Hair Cut', 'price' => 500]);
        Service::create(['name' => 'Beard Trim', 'price' => 200]);
        Service::create(['name' => 'Facial', 'price' => 1200]);
        Service::create(['name' => 'Hair Color', 'price' => 2500]);
    }
}