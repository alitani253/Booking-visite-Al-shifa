<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Booking extends Model
{

    use HasFactory;

    protected $fillable = [
        'visitor_name',
        'visitor_email',
        'visitor_phone',
        'job_function',
        'time_slot_id',
        'visit_date',
        'confirmation_code',
        'status',
        'rejection_reason',
        'language',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec le créneau horaire
     */
    public function timeSlot(): BelongsTo
    {
        return $this->belongsTo(TimeSlot::class);
    }

    /**
     * Relation avec le feedback
     */
    public function feedback(): HasOne
    {
        return $this->hasOne(Feedback::class);
    }

    /**
     * Générer un code de confirmation unique
     */
    public static function generateConfirmationCode(): string
    {
        do {
            $code = 'ALSHIFA-' . strtoupper(Str::random(8));
        } while (self::where('confirmation_code', $code)->exists());

        return $code;
    }

    /**
     * Boot du modèle pour générer automatiquement le code de confirmation
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($booking) {
            if (empty($booking->confirmation_code)) {
                $booking->confirmation_code = self::generateConfirmationCode();
            }
        });
    }
}
