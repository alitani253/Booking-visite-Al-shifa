<?php

use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\TimeSlotController;
use App\Http\Controllers\FeedbackController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Routes pour les créneaux horaires
Route::prefix('time-slots')->group(function () {
    Route::get('/available-dates', [TimeSlotController::class, 'getAvailableDates']);
    Route::get('/available-slots', [TimeSlotController::class, 'getAvailableSlots']);
});

// Routes pour les réservations
Route::prefix('bookings')->group(function () {
    Route::post('/', [BookingController::class, 'store']);
    Route::get('/{confirmationCode}', [BookingController::class, 'show']);
    Route::delete('/{confirmationCode}', [BookingController::class, 'cancel']);
});

// Route pour le feedback
Route::post('/feedback', [FeedbackController::class, 'store']);
