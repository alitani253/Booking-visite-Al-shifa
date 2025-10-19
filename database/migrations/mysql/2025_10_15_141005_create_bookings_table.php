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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('visitor_name');
            $table->string('visitor_email');
            $table->foreignId('time_slot_id')->constrained()->onDelete('cascade');
            $table->string('confirmation_code')->unique();
            $table->enum('status', ['confirmed', 'cancelled', 'completed'])->default('confirmed');
            $table->string('language', 2)->default('fr'); // fr, ar, en
            $table->timestamps();

            // Index pour améliorer les performances
            $table->index('confirmation_code');
            $table->index('visitor_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
