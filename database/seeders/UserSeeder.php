<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin PowerFit',
            'email' => 'admin@powerfit.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Member PowerFit',
            'email' => 'user@powerfit.com',
            'password' => Hash::make('password'),
            'role' => 'user'
        ]);
    }
}
