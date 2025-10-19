<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class TimeSlotController extends Controller
{
    /**
     * Récupérer les créneaux disponibles pour une date donnée
     */
    public function getAvailableSlots(Request $request): JsonResponse
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
        ]);

        $date = $request->date;
        $parsedDate = Carbon::parse($date);

        // Récupérer tous les créneaux actifs qui couvrent cette date
        $timeSlots = TimeSlot::where('is_active', true)
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->orderBy('start_time')
            ->get()
            ->map(function ($slot) use ($date) {
                return [
                    'id' => $slot->id,
                    'name' => $slot->name,
                    'start_time' => $slot->start_time,
                    'end_time' => $slot->end_time,
                    'slot_duration' => $slot->slot_duration,
                    'available_spots' => $slot->getAvailableSpotsForDate($date),
                    'max_visitors' => $slot->max_visitors,
                    'is_available' => $slot->isAvailableForDate($date),
                ];
            })
            ->filter(function ($slot) {
                return $slot['is_available']; // Retourner seulement les créneaux disponibles
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => $timeSlots,
        ]);
    }

    /**
     * Récupérer les dates disponibles pour les N prochains jours
     * Note: Avec la nouvelle structure, toutes les dates dans la plage sont potentiellement disponibles
     */
    public function getAvailableDates(Request $request): JsonResponse
    {
        $days = $request->input('days', 30);

        // Récupérer les configurations de créneaux actives
        $timeSlots = TimeSlot::where('is_active', true)->get();

        if ($timeSlots->isEmpty()) {
            return response()->json([
                'success' => true,
                'data' => [],
            ]);
        }

        // Trouver la plage de dates globale
        $minStartDate = $timeSlots->min('start_date');
        $maxEndDate = $timeSlots->max('end_date');

        $startDate = Carbon::parse($minStartDate)->max(Carbon::tomorrow());
        
        $endDate = Carbon::parse($maxEndDate)->min(Carbon::today()->addDays($days));

        $availableDates = [];
        $currentDate = $startDate->copy();

        while ($currentDate->lte($endDate)) {
            // Vérifier si au moins un créneau est disponible pour cette date
            $hasAvailableSlot = false;

            foreach ($timeSlots as $slot) {
                if ($slot->isAvailableForDate($currentDate->toDateString())) {
                    $hasAvailableSlot = true;
                    break;
                }
            }

            if ($hasAvailableSlot) {
                $availableDates[] = [
                    'date' => $currentDate->toDateString(),
                    'formatted' => $currentDate->translatedFormat('l d F Y'),
                ];
            }

            $currentDate->addDay();
        }

        return response()->json([
            'success' => true,
            'data' => $availableDates,
        ]);
    }
}
