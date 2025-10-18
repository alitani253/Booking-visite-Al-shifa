<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\TimeSlotController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\AuthManager\AuthManagerController; 
use App\Http\Controllers\Admin\AdminController2; 

Route::get('/', function () { 
    return view('home');
});


// Routes d'authentification - Groupe "guest" (utilisateurs non connectés)
Route::middleware('guest')->group(function () {
    // Affichage du formulaire de connexion
    Route::get('/login', [AuthManagerController::class, 'showLogin'])->name('showLogin');

    // Soumission du formulaire de connexion
    Route::post('/login/submit', [AuthManagerController::class, 'login'])->name('login.submit');
}); 


/*
|--------------------------------------------------------------------------
| Routes protégées (nécessitent une authentification)
|--------------------------------------------------------------------------
*/

// Routes pour utilisateurs authentifiés
Route::middleware('auth')->group(function () {

    // Confirmation du mot de passe (pour nouveaux utilisateurs)
    Route::get('/login/confirm', [AuthManagerController::class, 'showLoginConfirm'])->name('showLoginConfirm');
    Route::post('/login-confirm', [AuthManagerController::class, 'loginConfirm'])->name('loginConfirm.submit');

    // Page de test / tableau de bord
    Route::get('/test', [AuthManagerController::class, 'test'])->name('test');
   // Route::get('/test2', [AuthManagerController::class, 'test2'])->name('test');


    // Déconnexion
    Route::post('/logout', [AuthManagerController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Routes Administration (nécessitent authentification + rôle admin)
|--------------------------------------------------------------------------
*/

// Routes pour administrateurs uniquement
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Gestion des utilisateurs
    Route::get('/gestion', [AdminController2::class, 'showAdminGestion'])->name('gestion');

    // Création d'un utilisateur (API JSON)
    Route::post('/users/create', [AdminController2::class, 'createUser'])->name('users.create');

    // Réinitialisation du mot de passe (API JSON)
    Route::post('/users/reset-password', [AdminController2::class, 'resetPassword'])->name('users.resetPassword');
});








// Feedback route
Route::get('/feedback', [FeedbackController::class, 'show'])->name('feedback.show');

// Chatbot route
Route::post('/api/chatbot/message', [\App\Http\Controllers\ChatbotController::class, 'store'])->name('chatbot.store');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Login routes (no auth required)
   // Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    //Route::post('/login', [AdminController::class, 'login'])->name('login.submit');

    // Protected admin routes
    Route::middleware(['admin.auth'])->group(function () {
        //Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        //Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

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

        //User management (superadmin only)
        //Route::get('/users', [\App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('users.index');
        //Route::post('/users', [\App\Http\Controllers\Admin\UserManagementController::class, 'store'])->name('users.store');
        //Route::post('/users/{id}/reset-password', [\App\Http\Controllers\Admin\UserManagementController::class, 'resetPassword'])->name('users.resetPassword');
        //Route::post('/users/{id}/toggle-active', [\App\Http\Controllers\Admin\UserManagementController::class, 'toggleActive'])->name('users.toggleActive');
        //Route::delete('/users/{id}', [\App\Http\Controllers\Admin\UserManagementController::class, 'destroy'])->name('users.destroy');
    });
});
