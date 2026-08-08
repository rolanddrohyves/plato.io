<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Créer l'utilisateur admin
        $admin = User::create([
            'name' => 'Admin Platô',
            'email' => 'admin@platao.io',
            'password' => Hash::make('password123'),
            'phone' => '0102030405',
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $this->command->info('Admin créé avec succès !');
        $this->command->info('Email: admin@platao.io');
        $this->command->info('Mot de passe: password123');
    }
}
