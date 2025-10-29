<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\middleware\RoleMiddleware;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'prenom' => 'Admin',
            'nom' => 'Direction',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'prenom' => 'Responsable',
            'nom' => 'RH',
            'email' => 'rh@example.com',
            'password' => Hash::make('password123'),
            'role' => 'responsable',
        ]);
    }
}
