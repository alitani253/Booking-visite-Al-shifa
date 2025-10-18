<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Nouvelle structure:
     * - Au lieu de créer une ligne par jour, on crée UNE configuration
     * - Avec date_debut et date_fin pour définir la période active
     * - Les réservations (bookings) contiendront la date choisie par l'utilisateur
     */
    public function up(): void
    {
        // Supprimer la contrainte de clé étrangère sur bookings
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['time_slot_id']);
        });

        // Supprimer l'ancienne table et la recréer avec la nouvelle structure
        Schema::dropIfExists('time_slots');

        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Nom du créneau: Ex: Groupe 1, Groupe 2');
            $table->date('start_date')->comment('Date de début de la période');
            $table->date('end_date')->comment('Date de fin de la période');
            $table->time('start_time')->comment('Heure de début: Ex: 09:00');
            $table->time('end_time')->comment('Heure de fin: Ex: 10:30');
            $table->integer('slot_duration')->default(90)->comment('Durée en minutes');
            $table->integer('max_visitors')->default(10)->comment('Nombre max de visiteurs par créneau');
            $table->boolean('is_active')->default(true)->comment('Actif ou non');
            $table->json('excluded_days')->nullable()->comment('Jours exclus: [5] pour vendredi');
            $table->timestamps();
        });

        // Recréer la table bookings pour inclure la date de visite choisie et remettre la contrainte
        Schema::table('bookings', function (Blueprint $table) {
            $table->date('visit_date')->after('time_slot_id')->comment('Date de visite choisie par le visiteur');
            $table->foreign('time_slot_id')->references('id')->on('time_slots')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('visit_date');
        });

        Schema::dropIfExists('time_slots');
    }
};
