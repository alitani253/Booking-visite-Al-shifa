<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vérifier si un superadmin existe déjà
        $superAdminExists = DB::table('users')->where('role', 'superadmin')->exists();

        if (!$superAdminExists) {
            DB::table('users')->insert([
                'name' => 'Super Administrateur',
                'email' => 'superadmin@alshifa.dj',
                'role' => 'superadmin',
                'is_active' => true,
                'password' => Hash::make('SuperAdmin@2025'),
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->command->info('✅ Compte super administrateur créé avec succès !');
            $this->command->info('📧 Email: superadmin@alshifa.dj');
            $this->command->info('🔑 Mot de passe: SuperAdmin@2025');
        } else {
            $this->command->warn('⚠️  Un compte super administrateur existe déjà.');
        }
    }
}
