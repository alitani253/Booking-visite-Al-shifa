<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class FeedbackController extends Controller
{
    /**
     * Show the feedback form
     */
    public function show(Request $request)
    {
        $code = $request->query('code');

        if (!$code) {
            abort(404, 'Code de confirmation manquant');
        }

        // Verify booking exists and is completed
        $booking = Booking::where('confirmation_code', $code)
            ->where('status', 'completed')
            ->first();

        if (!$booking) {
            abort(404, 'Réservation non trouvée ou non complétée');
        }

        // Check if feedback already submitted
        if ($booking->feedback()->exists()) {
            return view('feedback-already-submitted', ['language' => $booking->language]);
        }

        return view('feedback', ['language' => $booking->language, 'booking' => $booking]);
    }

    /**
     * Store the feedback
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'confirmation_code' => 'required|string',
            'q1' => 'required|integer|min:1|max:5',
            'q2' => 'required|integer|min:1|max:5',
            'q3' => 'required|string',
            'q4' => 'required|string',
            'comments' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Find booking
        $booking = Booking::where('confirmation_code', $request->confirmation_code)
            ->where('status', 'completed')
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Réservation non trouvée ou non complétée',
            ], 404);
        }

        // Check if feedback already exists
        if ($booking->feedback()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Vous avez déjà soumis votre feedback pour cette visite',
            ], 400);
        }

        // Create feedback
        $feedback = Feedback::create([
            'booking_id' => $booking->id,
            'q1' => $request->q1,
            'q2' => $request->q2,
            'q3' => $request->q3,
            'q4' => $request->q4,
            'comments' => $request->comments,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Merci pour votre feedback!',
        ]);
    }
}
