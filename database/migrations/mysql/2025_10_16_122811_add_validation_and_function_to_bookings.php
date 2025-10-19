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
        // Ajouter les colonnes manquantes
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'visitor_phone')) {
                $table->string('visitor_phone')->nullable()->after('visitor_email');
            }
            if (!Schema::hasColumn('bookings', 'job_function')) {
                $table->string('job_function')->nullable()->after('visitor_phone');
            }
            if (!Schema::hasColumn('bookings', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable();
            }
        });

        // Pour SQL Server, on doit d'abord supprimer la contrainte CHECK avant de supprimer la colonne
        DB::statement("
            DECLARE @constraintName NVARCHAR(200)
            SELECT @constraintName = name FROM sys.check_constraints
            WHERE parent_object_id = OBJECT_ID('bookings')
            AND COL_NAME(parent_object_id, parent_column_id) = 'status'

            IF @constraintName IS NOT NULL
                EXEC('ALTER TABLE bookings DROP CONSTRAINT ' + @constraintName)
        ");

        // Maintenant on peut supprimer et recréer la colonne
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('status', ['pending', 'validated', 'rejected', 'confirmed', 'cancelled', 'completed'])->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['visitor_phone', 'job_function', 'rejection_reason']);
            $table->dropColumn('status');
        });

        // Restaurer l'ancien enum
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('status', ['confirmed', 'cancelled', 'completed'])->default('confirmed');
        });
    }
};
