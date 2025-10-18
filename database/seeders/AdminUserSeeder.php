<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vérifier si un admin existe déjà
        $adminExists = DB::table('users')->where('role', 'admin')->exists();

        if (!$adminExists) {
            DB::table('users')->insert([
                'name' => 'Administrateur',
                'email' => 'admin@alshifa.dj',
                'role' => 'admin',
                'password' => Hash::make('Admin@2025'),
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->command->info('✅ Compte administrateur créé avec succès !');
            $this->command->info('📧 Email: admin@alshifa.dj');
            $this->command->info('🔑 Mot de passe: Admin@2025');
        } else {
            $this->command->warn('⚠️  Un compte administrateur existe déjà.');
        }
    }
}
