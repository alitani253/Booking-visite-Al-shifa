<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Mail\BookingCompleted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class VisitScanController extends Controller
{
    /**
     * Afficher les détails de la visite après scan du QR code
     * et marquer la visite comme complétée
     */
    public function scanVisit(string $confirmationCode)
    {
        try {
            DB::beginTransaction();

            // Récupérer la réservation avec le code de confirmation
            $booking = Booking::with('timeSlot')
                ->where('confirmation_code', $confirmationCode)
                ->firstOrFail();

            // Vérifier si la visite a déjà été complétée (QR code déjà scanné)
            if ($booking->status === 'completed') {
                return view('admin.visit-scan', [
                    'alreadyScanned' => true,
                    'booking' => $booking,
                    'message' => 'Ce QR code a déjà été scanné ! La visite a été marquée comme complétée précédemment.',
                ]);
            }

            // Vérifier que la réservation est validée ou confirmée
            if (!in_array($booking->status, ['validated', 'confirmed'])) {
                return view('admin.visit-scan', [
                    'error' => true,
                    'message' => 'Cette réservation n\'est pas valide pour le scan. Statut actuel: ' . $booking->status,
                    'booking' => $booking,
                ]);
            }

            // Marquer la visite comme complétée
            $previousStatus = $booking->status;
            $booking->update(['status' => 'completed']);

            DB::commit();

            // Envoyer l'email de remerciement avec le lien vers le questionnaire de feedback
            try {
                Mail::to($booking->visitor_email)
                    ->send(new BookingCompleted($booking));

                Log::info('Email de visite complétée envoyé', [
                    'booking_id' => $booking->id,
                    'email' => $booking->visitor_email,
                ]);
            } catch (\Exception $mailError) {
                // Logger l'erreur mais ne pas bloquer l'opération
                Log::error('Erreur lors de l\'envoi de l\'email de visite complétée', [
                    'booking_id' => $booking->id,
                    'email' => $booking->visitor_email,
                    'error' => $mailError->getMessage()
                ]);
            }

            return view('admin.visit-scan', [
                'success' => true,
                'booking' => $booking,
                'previousStatus' => $previousStatus,
                'message' => 'Visite marquée comme complétée avec succès! Un email de remerciement a été envoyé au visiteur.',
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();

            return view('admin.visit-scan', [
                'error' => true,
                'notFound' => true,
                'message' => 'Code de confirmation invalide ou réservation introuvable.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return view('admin.visit-scan', [
                'error' => true,
                'message' => 'Une erreur est survenue: ' . $e->getMessage(),
            ]);
        }
    }
}
