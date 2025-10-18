<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserManagementController extends Controller
{
    /**
     * Afficher la liste des utilisateurs (réservé au superadmin)
     */
    public function index(Request $request)
    {
        // Vérifier que l'utilisateur est superadmin
        if (session('admin_user_role') !== 'superadmin') {
            abort(403, 'Accès non autorisé');
        }

        $users = DB::table('users')
            ->whereIn('role', ['admin', 'superadmin'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Si c'est une requête AJAX, retourner JSON
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['users' => $users]);
        }

        // Sinon, retourner la vue
        return view('admin.users.index');
    }

    /**
     * Créer un nouvel admin
     */
    public function store(Request $request)
    {
        // Vérifier que l'utilisateur est superadmin
        if (session('admin_user_role') !== 'superadmin') {
            return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,superadmin',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::table('users')->insert([
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
                'password' => Hash::make($request->password),
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Utilisateur créé avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de l\'utilisateur'
            ], 500);
        }
    }

    /**
     * Réinitialiser le mot de passe d'un admin
     */
    public function resetPassword(Request $request, $id)
    {
        // Vérifier que l'utilisateur est superadmin
        if (session('admin_user_role') !== 'superadmin') {
            return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
        }

        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Mot de passe invalide',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::table('users')
                ->where('id', $id)
                ->update([
                    'password' => Hash::make($request->password),
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Mot de passe réinitialisé avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la réinitialisation'
            ], 500);
        }
    }

    /**
     * Activer/Désactiver un admin
     */
    public function toggleActive($id)
    {
        // Vérifier que l'utilisateur est superadmin
        if (session('admin_user_role') !== 'superadmin') {
            return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
        }

        try {
            $user = DB::table('users')->where('id', $id)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur introuvable'
                ], 404);
            }

            // Ne pas désactiver son propre compte
            if ($user->id == session('admin_user_id')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez pas désactiver votre propre compte'
                ], 400);
            }

            $newStatus = !$user->is_active;

            DB::table('users')
                ->where('id', $id)
                ->update([
                    'is_active' => $newStatus,
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => $newStatus ? 'Utilisateur activé' : 'Utilisateur désactivé',
                'is_active' => $newStatus
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'opération'
            ], 500);
        }
    }

    /**
     * Supprimer un admin
     */
    public function destroy($id)
    {
        // Vérifier que l'utilisateur est superadmin
        if (session('admin_user_role') !== 'superadmin') {
            return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
        }

        try {
            $user = DB::table('users')->where('id', $id)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur introuvable'
                ], 404);
            }

            // Ne pas supprimer son propre compte
            if ($user->id == session('admin_user_id')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez pas supprimer votre propre compte'
                ], 400);
            }

            DB::table('users')->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Utilisateur supprimé avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression'
            ], 500);
        }
    }
}
