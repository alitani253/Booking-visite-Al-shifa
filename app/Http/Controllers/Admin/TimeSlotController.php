<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TimeSlot;
use Carbon\Carbon;

class TimeSlotController extends Controller
{
    public function index(Request $request)
    {
        // Vérifier que l'utilisateur est superadmin
        if (session('admin_user_role') !== 'superadmin') {
            abort(403, 'Accès non autorisé');
        }

        $query = TimeSlot::query();

        // Filter by date range
        if ($request->has('date')) {
            $date = Carbon::parse($request->date);
            $query->where('start_date', '<=', $date)
                ->where('end_date', '>=', $date);
        }

        // Filter by day of week (dans la nouvelle structure, on ne peut pas filtrer directement)
        // On charge tous et on affiche

        $timeSlots = $query->orderBy('start_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->paginate(50);

        return view('admin.timeslots.index', compact('timeSlots'));
    }

    public function store(Request $request)
    {
        // Vérifier que l'utilisateur est superadmin
        if (session('admin_user_role') !== 'superadmin') {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
            }
            abort(403, 'Accès non autorisé');
        }

        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'slot_duration' => 'required|integer|min:5|max:120',
        ]);

        // Calculer automatiquement le nombre de places
        $startTime = Carbon::createFromFormat('H:i', $request->start_time);
        $endTime = Carbon::createFromFormat('H:i', $request->end_time);
        $totalMinutes = $startTime->diffInMinutes($endTime);
        $maxVisitors = floor($totalMinutes / $request->slot_duration);

        $date = Carbon::parse($request->date);

        // Créer une période pour cette date spécifique
        // On utilise start_date = end_date pour une journée unique
        TimeSlot::create([
            'name' => "Créneaux du " . $date->format('d/m/Y'),
            'start_date' => $date,
            'end_date' => $date, // Même date = journée unique
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'slot_duration' => $request->slot_duration,
            'max_visitors' => $maxVisitors,
            'is_active' => true,
            'excluded_days' => [5], // Vendredi exclu par défaut (5 = vendredi en dayOfWeek)
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Période créée avec succès ({$maxVisitors} places disponibles)"
            ]);
        }

        return redirect()->route('admin.timeslots.index')
            ->with('success', "Période créée avec succès ({$maxVisitors} places disponibles)");
    }

    public function update(Request $request, TimeSlot $timeSlot)
    {
        // Vérifier que l'utilisateur est superadmin
        if (session('admin_user_role') !== 'superadmin') {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
            }
            abort(403, 'Accès non autorisé');
        }

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'max_visitors' => 'required|integer|min:1|max:100',
            'excluded_days' => 'nullable|array',
            'excluded_days.*' => 'integer|min:0|max:6',
        ]);

        $updateData = [
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'max_visitors' => $request->max_visitors,
        ];

        // Ajouter excluded_days uniquement si présent dans la requête
        if ($request->has('excluded_days')) {
            $updateData['excluded_days'] = $request->excluded_days ?? [];
        }

        $timeSlot->update($updateData);

        // Return JSON response for AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Créneau horaire mis à jour avec succès'
            ]);
        }

        return redirect()->route('admin.timeslots.index')
            ->with('success', 'Créneau horaire mis à jour avec succès');
    }

    public function destroy(TimeSlot $timeSlot)
    {
        // Vérifier que l'utilisateur est superadmin
        if (session('admin_user_role') !== 'superadmin') {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Accès non autorisé');
        }

        // Check if there are bookings
        if ($timeSlot->bookings()->count() > 0) {
            return redirect()->route('admin.timeslots.index')
                ->with('error', 'Impossible de supprimer ce créneau car il contient des réservations');
        }

        $timeSlot->delete();
        return redirect()->route('admin.timeslots.index')
            ->with('success', 'Créneau horaire supprimé avec succès');
    }
}
