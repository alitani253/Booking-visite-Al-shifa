<?php

namespace Database\Seeders;

use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TimeSlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // NOUVELLE APPROCHE: Créer 3 configurations de créneaux avec date_debut et date_fin
        // Au lieu de générer une ligne par jour, on crée juste la configuration

        $startDate = Carbon::today();
        $endDate = Carbon::today()->addDays(90); // 90 jours de disponibilité

        // 3 créneaux fixes selon les règles de gestion
        $timeSlots = [
            [
                'name' => 'Groupe 1 - Matin',
                'start_time' => '09:00:00',
                'end_time' => '10:30:00',
                'duration' => 90
            ],
            [
                'name' => 'Groupe 2 - Matin',
                'start_time' => '10:30:00',
                'end_time' => '12:00:00',
                'duration' => 90
            ],
            [
                'name' => 'Groupe 3 - Après-midi',
                'start_time' => '14:30:00',
                'end_time' => '16:00:00',
                'duration' => 90
            ],
        ];

        foreach ($timeSlots as $slot) {
            TimeSlot::create([
                'name' => $slot['name'],
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'start_time' => $slot['start_time'],
                'end_time' => $slot['end_time'],
                'slot_duration' => $slot['duration'],
                'max_visitors' => 10, // 10 visiteurs max par groupe
                'is_active' => true,
                'excluded_days' => json_encode([5]), // Exclure vendredi (5 = Friday)
            ]);
        }

        $this->command->info('✅ 3 configurations de créneaux créées avec succès!');
        $this->command->info('📅 Période: ' . $startDate->format('d/m/Y') . ' au ' . $endDate->format('d/m/Y'));
        $this->command->info('⏰ Groupe 1: 09h00-10h30 | Groupe 2: 10h30-12h00 | Groupe 3: 14h30-16h00');
        $this->command->info('👥 10 places max par créneau');
        $this->command->info('🚫 Vendredis exclus');
    }
}
