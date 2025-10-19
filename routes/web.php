<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\TimeSlotController;
use App\Http\Controllers\Admin\VisitScanController;
use App\Http\Controllers\FeedbackController;

Route::get('/', function () {
    return view('home');
});

// Feedback route
Route::get('/feedback', [FeedbackController::class, 'show'])->name('feedback.show');

// Chatbot route
Route::post('/api/chatbot/message', [\App\Http\Controllers\ChatbotController::class, 'store'])->name('chatbot.store');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Login routes (no auth required)
    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.submit');

    // Protected admin routes
    Route::middleware(['admin.auth'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

        // QR Code Scan Route - Sécurisé pour admin et superadmin
        Route::get('/scan-visit/{confirmationCode}', [VisitScanController::class, 'scanVisit'])->name('scan.visit');

        // Bookings management
        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        Route::post('/bookings/{booking}/validate', [BookingController::class, 'validate'])->name('bookings.validate');
        Route::post('/bookings/{booking}/reject', [BookingController::class, 'reject'])->name('bookings.reject');
        Route::post('/bookings/{booking}/mark-completed', [BookingController::class, 'markAsCompleted'])->name('bookings.markAsCompleted');
        Route::post('/bookings/{booking}/mark-no-show', [BookingController::class, 'markAsNoShow'])->name('bookings.markAsNoShow');
        Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');

        // Time slots management
        Route::get('/time-slots', [TimeSlotController::class, 'index'])->name('timeslots.index');
        Route::post('/time-slots', [TimeSlotController::class, 'store'])->name('timeslots.store');
        Route::put('/time-slots/{timeSlot}', [TimeSlotController::class, 'update'])->name('timeslots.update');
        Route::delete('/time-slots/{timeSlot}', [TimeSlotController::class, 'destroy'])->name('timeslots.destroy');

        // Feedbacks management
        Route::get('/feedbacks', [\App\Http\Controllers\Admin\FeedbackController::class, 'index'])->name('feedbacks.index');

        // User management (superadmin only)
        Route::get('/users', [\App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('users.index');
        Route::post('/users', [\App\Http\Controllers\Admin\UserManagementController::class, 'store'])->name('users.store');
        Route::post('/users/{id}/reset-password', [\App\Http\Controllers\Admin\UserManagementController::class, 'resetPassword'])->name('users.resetPassword');
        Route::post('/users/{id}/toggle-active', [\App\Http\Controllers\Admin\UserManagementController::class, 'toggleActive'])->name('users.toggleActive');
        Route::delete('/users/{id}', [\App\Http\Controllers\Admin\UserManagementController::class, 'destroy'])->name('users.destroy');
    });
});
