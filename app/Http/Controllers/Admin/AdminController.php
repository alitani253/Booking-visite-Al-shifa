<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\TimeSlot;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Authentification via la base de données
        $user = DB::table('users')
            ->where('email', $request->email)
            ->whereIn('role', ['admin', 'superadmin'])
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Vérifier si le compte est actif
            if (!$user->is_active) {
                return back()->withErrors(['error' => 'Votre compte a été désactivé. Contactez un super administrateur.'])->withInput();
            }

            session([
                'admin_logged_in' => true,
                'admin_user_id' => $user->id,
                'admin_user_name' => $user->name,
                'admin_user_email' => $user->email,
                'admin_user_role' => $user->role
            ]);

            return redirect()->route('admin.dashboard')->with('success', 'Connexion réussie !');
        }

        return back()->withErrors(['error' => 'Identifiants incorrects ou vous n\'êtes pas administrateur'])->withInput();
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user_id', 'admin_user_name', 'admin_user_email', 'admin_user_role']);
        return redirect()->route('admin.login')->with('success', 'Déconnexion réussie !');
    }

    public function dashboard()
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'today_bookings' => Booking::whereDate('created_at', today())->count(),
            'upcoming_bookings' => Booking::where('visit_date', '>=', today())
                ->whereIn('status', ['pending', 'validated'])
                ->count(),
            'total_slots' => TimeSlot::count(),
        ];

        $recentBookings = Booking::with('timeSlot')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }
}
