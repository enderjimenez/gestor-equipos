<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Administrador',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
        ]);

        User::updateOrCreate(['email' => 'tecnico@example.com'], [
            'name' => 'Técnico Soporte',
            'password' => Hash::make('Password123!'),
            'role' => 'tecnico',
        ]);

        User::updateOrCreate(['email' => 'consulta@example.com'], [
            'name' => 'Usuario Consulta',
            'password' => Hash::make('Password123!'),
            'role' => 'consulta',
        ]);
    }
}