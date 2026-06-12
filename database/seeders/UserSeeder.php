<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'super@desaos.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_SUPER_ADMIN,
        ]);

        User::create([
            'name' => 'Village Admin',
            'email' => 'admin@desaos.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_VILLAGE_ADMIN,
        ]);

        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'name' => 'Customer ' . $i,
                'email' => 'customer' . $i . '@desaos.com',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CUSTOMER,
            ]);
        }
    }
}
