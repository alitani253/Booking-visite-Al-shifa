<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimeSlot extends Model
{
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'slot_duration',
        'max_visitors',
        'is_active',
        'excluded_days',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'slot_duration' => 'integer',
        'max_visitors' => 'integer',
        'is_active' => 'boolean',
        'excluded_days' => 'array',
    ];

    /**
     * Relation avec les réservations
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Vérifier si le créneau est disponible pour une date donnée
     */
    public function isAvailableForDate(string $date): bool
    {
        $date = Carbon::parse($date);

        // Vérifier si la date est dans la période
        if ($date->lt($this->start_date) || $date->gt($this->end_date)) {
            return false;
        }

        // Vérifier si le jour est exclu (ex: vendredi)
        if ($this->excluded_days && in_array($date->dayOfWeek, $this->excluded_days)) {
            return false;
        }

        // Vérifier si le créneau est actif
        if (!$this->is_active) {
            return false;
        }

        // Compter les réservations pour cette date et ce créneau
        // On compte: pending, validated, completed et no_show
        // On ne compte PAS: cancelled et rejected (places libérées)
        $bookedCount = $this->bookings()
            ->where('visit_date', $date->toDateString())
            ->whereIn('status', ['pending', 'validated', 'completed', 'no_show'])
            ->count();

        return $bookedCount < $this->max_visitors;
    }

    /**
     * Obtenir le nombre de places disponibles pour une date
     */
    public function getAvailableSpotsForDate(string $date): int
    {
        $date = Carbon::parse($date);

        // Compter toutes les réservations qui occupent une place
        // On compte: pending, validated, completed et no_show
        // On ne compte PAS: cancelled et rejected (places libérées)
        $bookedCount = $this->bookings()
            ->where('visit_date', $date->toDateString())
            ->whereIn('status', ['pending', 'validated', 'completed', 'no_show'])
            ->count();

        return max(0, $this->max_visitors - $bookedCount);
    }
}
