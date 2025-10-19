<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\Booking;
use App\Mail\BookingConfirmation;

class TestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test l\'envoi d\'email de confirmation';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');

        $this->info('Test d\'envoi d\'email à : ' . $email);

        try {
            // Récupérer une réservation existante ou créer un exemple
            $booking = Booking::with('timeSlot')->first();

            if (!$booking) {
                $this->error('Aucune réservation trouvée. Créez d\'abord une réservation.');
                return 1;
            }

            // Temporairement changer l\'email
            $originalEmail = $booking->visitor_email;
            $booking->visitor_email = $email;

            $this->info('Envoi de l\'email...');

            Mail::to($email)->send(new BookingConfirmation($booking));

            $this->info('✓ Email envoyé avec succès!');

            // Restaurer l'email original
            $booking->visitor_email = $originalEmail;

            return 0;

        } catch (\Exception $e) {
            $this->error('✗ Erreur lors de l\'envoi de l\'email:');
            $this->error($e->getMessage());
            $this->error('Trace: ' . $e->getTraceAsString());
            return 1;
        }
    }
}
