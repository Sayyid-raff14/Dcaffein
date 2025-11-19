<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@dcaffein.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Kasir user
        User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir@dcaffein.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        // Manager user
        User::create([
            'name' => 'Manager',
            'email' => 'manager@dcaffein.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);

        // Chef user
        User::create([
            'name' => 'Chef',
            'email' => 'chef@dcaffein.com',
            'password' => Hash::make('password'),
            'role' => 'chef',
        ]);
    }
}
