<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    public function run(): void
    {
        // Créer un utilisateur de test
        User::firstOrCreate(
            ['username' => 'test'],
            [
                'name' => 'Utilisateur Test',
                'email' => 'test@stockos.com',
                'phone' => '0000000000',
                'password' => Hash::make('test123'),
                'plain_password' => 'test123',
                'role' => 'employee',
                'approved' => true,
                'blocked' => false,
                'is_beta_tester' => false,
                'app_version' => '1.0.0',
            ]
        );

        $this->command->info('✅ Utilisateur de test créé : test / test123');
    }
}
