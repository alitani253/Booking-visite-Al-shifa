<?php

namespace App\Http\Controllers\AuthManager;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;

class AuthManagerController extends Controller
{
    
     public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Affiche le formulaire de confirmation de mot de passe
     * Accessible uniquement aux utilisateurs authentifiés
     */
    public function showLoginConfirm()
    {
        // Vérifier que l'utilisateur est authentifié
        if (!Auth::check()) {
            return redirect()->route('showLogin')->withErrors([
                'email' => 'Veuillez vous connecter pour accéder à cette page.',
            ]);
        }

        /** @var User $user */
        $user = Auth::user();

        // Si l'utilisateur a déjà confirmé son mot de passe, rediriger vers le dashboard
        if ($user->user_boolean) {
            return redirect()->route('test')->with('info', 'Votre compte est déjà activé.');
        }

        return view('auth.loginConfirm');
    }

    public function test()
    {
        return view('auth.test');
    }

     public function test2()
    {
        return view('admin.test1');
    }



    /**
     * Authentifie un utilisateur avec protection contre les attaques par force brute
     */
    public function login(Request $request)
    {
        // Validation des identifiants
        $credentials = $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:4',
        ], [
            'email.required' => 'L\'adresse email est requise.',
            'email.email' => 'L\'adresse email doit être valide.',
            'password.required' => 'Le mot de passe est requis.',
            'password.min' => 'Le mot de passe doit contenir au moins 4 caractères.',
        ]);

        // Création d'une clé unique pour le rate limiting (basée sur email uniquement)
        // Note: Basé sur email uniquement pour environnement de développement
        // En production, ajoutez l'IP: sha1($email . '|' . $ip)
        $email = strtolower($request->input('email'));
        $ip = $request->ip();
        $throttleKey = 'login:' . sha1($email);

        // Debug: Logger l'IP et la clé pour diagnostic
        Log::debug("Login attempt - Email: {$email}, IP: {$ip}, Key: {$throttleKey}");

        // Vérifier si un blocage temporaire est actif (10 secondes après 5 tentatives)
        $lockKey = $throttleKey . ':lock';
        if (RateLimiter::tooManyAttempts($lockKey, 0)) {
            $seconds = RateLimiter::availableIn($lockKey);
            Log::warning("RateLimiter - BLOQUÉ: {$email} doit attendre {$seconds} secondes");

            return back()->withErrors([
                'email' => "⏱️ Trop de tentatives de connexion. Veuillez réessayer dans {$seconds} secondes.",
            ])->onlyInput('email');
        }

        // Tentative de connexion
        if (Auth::attempt(['email' => $email, 'password' => $request->input('password')], $request->filled('remember'))) {
            /** @var User $user */
            $user = Auth::user();

            // Vérifie si le compte est activé (user_boolean = true)
            if (!$user->user_boolean) {
                // Utilisateur doit confirmer son mot de passe
                return redirect()->route('showLoginConfirm')->with('info', 'Veuillez définir votre nouveau mot de passe.');
            }

            // Connexion réussie : réinitialiser le compteur et le blocage
            RateLimiter::clear($throttleKey);
            RateLimiter::clear($throttleKey . ':lock');
            Log::info("RateLimiter - Connexion réussie pour {$email}, compteurs réinitialisés");

            // Régénération de la session pour prévenir les attaques de fixation de session
            $request->session()->regenerate();

            // Redirection intelligente selon le rôle de l'utilisateur
            $redirectRoute = $this->getRedirectRouteByRole($user);

            return redirect()->intended(route($redirectRoute))->with('success', 'Connexion réussie !');
        }

        // Échec de la connexion : incrémenter le compteur
        // Les tentatives sont conservées pendant 60 secondes
        RateLimiter::hit($throttleKey, 60);
        $attempts = RateLimiter::attempts($throttleKey);

        // Si on atteint 5 tentatives, activer le blocage de 10 secondes
        if ($attempts >= 5) {
            $lockKey = $throttleKey . ':lock';
            RateLimiter::hit($lockKey, 10);
            Log::warning("RateLimiter - BLOCAGE ACTIVÉ: {$email} bloqué pour 10 secondes (tentative {$attempts})");
        } else {
            Log::info("RateLimiter - Échec connexion pour {$email}, tentative {$attempts}/5");
        }

        // Message générique pour éviter l'énumération des utilisateurs
        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');
    }


    /**
     * Confirme et met à jour le mot de passe d'un utilisateur
     */
    public function loginConfirm(Request $request)
    {
        // Validation sécurisée avec règles strictes
        $validated = $request->validate([
            'password_temp' => 'required|string',
            'password' => [
                'required',
                'confirmed',
                'string',
                PasswordRule::min(12)
                    ->mixedCase()
                    ->letters()
                    ->numbers()
                    ->symbols(),
            ],
            'password_confirmation' => 'required|string',
        ], [
            'password_temp.required' => 'Le mot de passe temporaire est requis.',
            'password.required' => 'Le nouveau mot de passe est requis.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 12 caractères.',
            'password_confirmation.required' => 'La confirmation du mot de passe est requise.',
        ]);

        // Récupération de l'utilisateur authentifié
        /** @var User|null $user */
        $user = Auth::user();

        if (!$user) {
            Auth::logout();
            return redirect()->route('showLogin')->withErrors([
                'email' => 'Session expirée. Veuillez vous reconnecter.',
            ]);
        }

        // Vérification du mot de passe temporaire
        if (!Hash::check($validated['password_temp'], $user->password)) {
            return back()->withErrors([
                'password_temp' => 'Le mot de passe temporaire est incorrect.',
            ])->withInput($request->except(['password', 'password_temp', 'password_confirmation']));
        }

        // Mise à jour sécurisée avec Eloquent (meilleure pratique)
        try {
            $user->password = Hash::make($validated['password']);
            $user->password_temp = null;
            $user->user_boolean = true;
            $user->save();

            // Régénération de la session après changement de mot de passe
            $request->session()->regenerate();

            return redirect()->route('test')->with('success', 'Mot de passe mis à jour avec succès !');
        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Une erreur est survenue lors de la mise à jour du mot de passe.',
            ]);
        }
    }

    /**
     * Déconnecte l'utilisateur en toute sécurité
     */
    public function logout(Request $request)
    {
        // Déconnexion de l'utilisateur
        Auth::logout();

        // Invalidation de la session pour éviter la réutilisation
        $request->session()->invalidate();

        // Régénération du token CSRF pour prévenir les attaques CSRF
        $request->session()->regenerateToken();

        // Redirection vers la page de connexion avec message de confirmation
        return redirect()->route('showLogin')->with('success', 'Vous avez été déconnecté avec succès.');
    }

    /**
     * Détermine la route de redirection selon le rôle de l'utilisateur
     *
     * @param User $user
     * @return string
     */
    private function getRedirectRouteByRole(User $user): string
    {
        // Vérifier si l'utilisateur a le rôle 'admin' (via Spatie Permission)
        if ($user->hasRole('admin')) {
            Log::info("Redirection admin pour {$user->email} vers admin.gestion");
            return 'admin.gestion';
        }

        // Par défaut, rediriger vers la route 'test' pour les utilisateurs normaux (role 'user')
        Log::info("Redirection user pour {$user->email} vers test");
        return 'test';
    }


}
