<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('time_slots', function (Blueprint $table) {
            // Renommer les colonnes
            $table->renameColumn('capacity', 'max_visitors');
            $table->renameColumn('booked', 'booked_count');

            // Ajouter les nouvelles colonnes
            $table->integer('available_spots')->default(0)->after('max_visitors');
            $table->integer('day_of_week')->nullable()->after('date');

            // Supprimer la colonne is_available (on la calculera dynamiquement)
            $table->dropColumn('is_available');
        });

        // Mettre à jour available_spots pour les enregistrements existants
        \DB::statement('UPDATE time_slots SET available_spots = max_visitors - booked_count');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('time_slots', function (Blueprint $table) {
            $table->renameColumn('max_visitors', 'capacity');
            $table->renameColumn('booked_count', 'booked');
            $table->dropColumn(['available_spots', 'day_of_week']);
            $table->boolean('is_available')->default(true);
        });
    }
};
