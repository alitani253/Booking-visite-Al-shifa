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
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->integer('q1')->comment('Satisfaction globale (1-5)');
            $table->integer('q2')->comment('Qualité de l\'accueil (1-5)');
            $table->string('q3')->comment('Propreté des installations');
            $table->string('q4')->comment('Recommandation (Oui/Non)');
            $table->text('comments')->nullable()->comment('Commentaires additionnels');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
