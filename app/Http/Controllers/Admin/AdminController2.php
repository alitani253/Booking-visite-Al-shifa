<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Models\Role; 

class AdminController2 extends Controller
{
    
     /**
     * Affiche la page de gestion des utilisateurs
     *
     * @return \Illuminate\View\View
     */
    public function showAdminGestion()
    {
        // Récupérer tous les utilisateurs avec leurs rôles (eager loading)
        $users = User::with('roles')->orderBy('created_at', 'desc')->paginate(10);

        // Récupérer tous les rôles disponibles
        $roles = Role::all();

        return view('admin.adminGestion', compact('users', 'roles'));
    }

     public function test2()
    {
        return view('admin.test1');
    }

    /**
     * Crée un nouvel utilisateur avec un mot de passe temporaire fourni par l'admin
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function createUser(Request $request): JsonResponse
    {
        try {
            // Validation des données
            $validated = $request->validate([
                'name'          => 'required|string|max:255|unique:users,name',
                'email'         => 'required|email|max:255|unique:users,email',
                'password_temp' => 'required|string|min:4',
                'role'          => 'nullable|array',
                'role.*'        => 'exists:roles,name',
            ], [
                'name.required' => 'Le nom est requis.',
                'name.unique' => 'Ce nom est déjà utilisé.',
                'email.required' => 'L\'adresse email est requise.',
                'email.email' => 'L\'adresse email doit être valide.',
                'email.unique' => 'Cette adresse email est déjà utilisée.',
                'password_temp.required' => 'Le mot de passe temporaire est requis.',
                'password_temp.min' => 'Le mot de passe temporaire doit contenir au moins 4 caractères.',
            ]);

            // Création de l'utilisateur
            $user = new User();
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->password = Hash::make($validated['password_temp']);
            $user->password_temp = $validated['password_temp'];
            $user->user_boolean = false; // L'utilisateur devra changer son mot de passe à la première connexion
            $user->create_by = Auth::user()->name ?? 'admin';
            $user->save();

            // Assigner les rôles si fournis (Spatie Permission)
            if (!empty($validated['role'])) {
                $user->assignRole($validated['role']);
            }

            // Retourner une réponse JSON de succès
            return response()->json([
                'success' => true,
                'message' => 'Utilisateur créé avec succès.',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'user_boolean' => $user->user_boolean,
                        'created_at' => $user->created_at,
                    ],
                    'temporary_password' => $validated['password_temp'],
                ]
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Erreurs de validation
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation.',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            // Autres erreurs
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la création de l\'utilisateur.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


     public function resetPassword(Request $request): JsonResponse
{
    $validated = $request->validate([
        'email'    => 'required|email|exists:users,email',
        'password' => 'required|string',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'Utilisateur introuvable'
        ], 404);
    }

    // ✅ Mise à jour sécurisée
    $user->password = Hash::make($request->password);
    $user->password_temp = $request->password; // <- correct ici !
    $user->user_boolean = false;
    $user->save();

    return response()->json([
        'status' => 'success',
        'message' => 'Mot de passe réinitialisé'
    ]);
}

}
