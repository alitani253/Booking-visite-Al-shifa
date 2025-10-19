<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Mail\BookingValidated;
use App\Mail\BookingCompleted;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with('timeSlot');

        // Filter by visit date (nouveau champ dans bookings)
        if ($request->has('date')) {
            $query->where('visit_date', $request->date);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Search by name or email
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('visitor_name', 'like', "%{$search}%")
                  ->orWhere('visitor_email', 'like', "%{$search}%")
                  ->orWhere('confirmation_code', 'like', "%{$search}%");
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load('timeSlot');
        return view('admin.bookings.show', compact('booking'));
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')
            ->with('success', 'Réservation supprimée avec succès');
    }

    public function validate(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return redirect()->route('admin.bookings.index')
                ->with('error', 'Cette réservation ne peut pas être validée');
        }

        $booking->update(['status' => 'validated']);

        // Charger la relation pour l'email
        $booking->load('timeSlot');

        // Envoyer l'email de validation au visiteur
        try {
            Mail::to($booking->visitor_email)
                ->send(new BookingValidated($booking));
        } catch (\Exception $mailError) {
            // Logger l'erreur mais ne pas bloquer la validation
            Log::error('Erreur lors de l\'envoi de l\'email de validation', [
                'booking_id' => $booking->id,
                'email' => $booking->visitor_email,
                'error' => $mailError->getMessage()
            ]);
        }

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Réservation validée avec succès. Un email de confirmation a été envoyé au visiteur.');
    }

    public function reject(Request $request, Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return redirect()->route('admin.bookings.index')
                ->with('error', 'Cette réservation ne peut pas être rejetée');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $booking->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        // TODO: Envoyer un email de rejet au visiteur avec la raison

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Réservation rejetée avec succès');
    }

    public function markAsCompleted(Booking $booking)
    {
        if ($booking->status !== 'validated') {
            return redirect()->route('admin.bookings.index')
                ->with('error', 'Seules les réservations validées peuvent être marquées comme complétées');
        }

        $booking->update(['status' => 'completed']);

        // Charger la relation pour l'email
        $booking->load('timeSlot');

        // Envoyer l'email avec le lien vers le feedback
        try {
            Mail::to($booking->visitor_email)
                ->send(new BookingCompleted($booking));
        } catch (\Exception $mailError) {
            // Logger l'erreur mais ne pas bloquer l'opération
            Log::error('Erreur lors de l\'envoi de l\'email de feedback', [
                'booking_id' => $booking->id,
                'email' => $booking->visitor_email,
                'error' => $mailError->getMessage()
            ]);
        }

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Visite marquée comme complétée. Un email avec le lien vers le questionnaire a été envoyé au visiteur.');
    }

    public function markAsNoShow(Booking $booking)
    {
        if ($booking->status !== 'validated') {
            return redirect()->route('admin.bookings.index')
                ->with('error', 'Seules les réservations validées peuvent être marquées comme absentes');
        }

        $booking->update(['status' => 'no_show']);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Visiteur marqué comme absent.');
    }
}
