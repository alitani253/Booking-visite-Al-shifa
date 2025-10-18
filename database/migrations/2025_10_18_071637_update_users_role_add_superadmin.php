<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Ajouter un champ is_active pour désactiver les admins
            $table->boolean('is_active')->default(true)->after('role');
        });

        // Supprimer toutes les contraintes CHECK existantes sur la colonne role
        $constraints = DB::select("
            SELECT name
            FROM sys.check_constraints
            WHERE parent_object_id = OBJECT_ID('users')
            AND COL_NAME(parent_object_id, parent_column_id) = 'role'
        ");

        foreach ($constraints as $constraint) {
            DB::statement("ALTER TABLE users DROP CONSTRAINT [{$constraint->name}]");
        }

        // Créer la nouvelle contrainte avec superadmin
        DB::statement("ALTER TABLE users ADD CONSTRAINT CK_users_role CHECK (role IN ('superadmin', 'admin', 'user'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        DB::statement("ALTER TABLE users DROP CONSTRAINT IF EXISTS CK_users_role");
        DB::statement("ALTER TABLE users ADD CONSTRAINT CK_users_role CHECK (role IN ('admin', 'user'))");
    }
};
