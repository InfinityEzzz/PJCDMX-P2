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
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'active' => true,
        ]);
        $admin->assignRole('admin');

        // Usuario regular
        $user = User::create([
            'name' => 'Usuario Prueba',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'active' => true,
        ]);
        $user->assignRole('user');

        // Más usuarios de prueba
        User::factory(5)->create()->each(function ($user) {
            $user->assignRole('user');
        });
    }
}
