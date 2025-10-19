<?php

namespace App\Http\Controllers\Api;

use App\Models\Booking;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use App\Mail\BookingConfirmation;
use App\Mail\BookingPending;
use App\Mail\BookingValidated;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    /**
     * Créer une nouvelle réservation
     */
    public function store(Request $request): JsonResponse
    {
        // Validation des données
        $validator = Validator::make($request->all(), [
            'visitor_name' => 'required|string|max:255',
            'visitor_email' => 'required|email|max:255',
            'visitor_phone' => 'required|string|regex:/^77[0-9]{6}$/|size:8',
            'job_function' => 'required|string|max:255',
            'time_slot_id' => 'required|exists:time_slots,id',
            'visit_date' => 'required|date|after_or_equal:today',
            'language' => 'required|in:fr,ar,en,zh',
        ], [
            'visitor_phone.required' => 'Le numéro de téléphone est requis.',
            'visitor_phone.regex' => 'Le numéro de téléphone doit commencer par 77 et contenir exactement 8 chiffres (exemple: 77123456).',
            'visitor_phone.size' => 'Le numéro de téléphone doit contenir exactement 8 chiffres.',
            'visitor_email.required' => 'L\'adresse email est requise.',
            'visitor_email.email' => 'L\'adresse email n\'est pas valide.',
            'visitor_name.required' => 'Le nom complet est requis.',
            'job_function.required' => 'La fonction est requise.',
            'visit_date.required' => 'La date de visite est requise.',
            'visit_date.after_or_equal' => 'La date de visite doit être aujourd\'hui ou dans le futur.',
            'time_slot_id.required' => 'Le créneau horaire est requis.',
            'time_slot_id.exists' => 'Le créneau horaire sélectionné n\'existe pas.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Vérifier si une réservation existe déjà avec cet email ou ce numéro de téléphone
            // QUEL QUE SOIT LE STATUT (bloquer tous les doublons)
            $existingBooking = Booking::where(function($query) use ($request) {
                $query->where('visitor_email', $request->visitor_email)
                      ->orWhere('visitor_phone', $request->visitor_phone);
            })
            ->first();

            if ($existingBooking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une réservation existe déjà avec cet email ou ce numéro de téléphone. Les doublons ne sont pas autorisés.',
                ], 400);
            }

            // Vérifier la disponibilité du créneau pour la date choisie
            $timeSlot = TimeSlot::find($request->time_slot_id);

            if (!$timeSlot->isAvailableForDate($request->visit_date)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce créneau horaire n\'est plus disponible pour cette date.',
                ], 400);
            }

            // Créer la réservation avec statut "pending" en attente de validation
            $booking = Booking::create([
                'visitor_name' => $request->visitor_name,
                'visitor_email' => $request->visitor_email,
                'visitor_phone' => $request->visitor_phone,
                'job_function' => $request->job_function,
                'time_slot_id' => $request->time_slot_id,
                'visit_date' => $request->visit_date,
                'language' => $request->language,
                'status' => 'pending', // En attente de validation par l'opérateur
            ]);

            // Charger la relation pour l'email
            $booking->load('timeSlot');

            DB::commit();

            // Envoyer l'email de demande en cours de traitement (après le commit)
            try {
                Mail::to($booking->visitor_email)
                    ->send(new BookingPending($booking));
            } catch (\Exception $mailError) {
                // Logger l'erreur mais ne pas échouer la réservation
                Log::error('Erreur lors de l\'envoi de l\'email de demande en cours', [
                    'booking_id' => $booking->id,
                    'email' => $booking->visitor_email,
                    'error' => $mailError->getMessage()
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Réservation confirmée avec succès.',
                'data' => [
                    'booking' => $booking,
                    'confirmation_code' => $booking->confirmation_code,
                ],
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la réservation.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Récupérer une réservation par son code de confirmation
     */
    public function show(string $confirmationCode): JsonResponse
    {
        $booking = Booking::with('timeSlot')
            ->where('confirmation_code', $confirmationCode)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Réservation non trouvée.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $booking,
        ]);
    }

    /**
     * Annuler une réservation
     */
    public function cancel(string $confirmationCode): JsonResponse
    {
        try {
            DB::beginTransaction();

            $booking = Booking::with('timeSlot')
                ->where('confirmation_code', $confirmationCode)
                ->where('status', 'confirmed')
                ->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée ou déjà annulée.',
                ], 404);
            }

            // Annuler la réservation
            $booking->update(['status' => 'cancelled']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Réservation annulée avec succès.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'annulation.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
