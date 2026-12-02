<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@sistema.edu.co'],
            [
                'name' => 'Admin Principal',
                'role' => 'admin',
                'password' => Hash::make('Admin#2025'),
            ]
        );
    }
}