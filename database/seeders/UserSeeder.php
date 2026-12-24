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
            'name' => 'Administrateur',
            'email' => 'admin@lolison.com',
            'phone' => '+22890000000',
            'address' => 'Siège LOLI\'SON GLOBAL',
            'city' => 'Lomé',
            'country' => 'Togo',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => true,
        ]);

        User::create([
            'name' => 'Client Test',
            'email' => 'client@test.com',
            'phone' => '+22890000001',
            'address' => 'Rue 1, Bè',
            'city' => 'Lomé',
            'country' => 'Togo',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'status' => true,
        ]);

        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => 'Client '.$i,
                'email' => 'client'.$i.'@test.com',
                'phone' => '+2289000000'.($i + 1),
                'address' => 'Quartier '.$i,
                'city' => 'Lomé',
                'country' => 'Togo',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'status' => true,
            ]);
        }
    }
}
