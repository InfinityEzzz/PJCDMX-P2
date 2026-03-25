<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario admin
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'active' => true,
        ]);

        // Usuario regular
        User::create([
            'name' => 'Usuario Prueba',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'active' => true,
        ]);

        // Más usuarios de prueba
        User::factory(5)->create();
    }
}
