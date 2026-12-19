<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('signalements', function (Blueprint $table) {

            // Clé primaire
            $table->id();

            // Clé étrangère vers les véhicules
            $table->foreignId('vehicule_id')
                  ->constrained('vehicules')
                  ->restrictOnDelete();

            // Clé étrangère vers les conducteurs
            $table->foreignId('conducteur_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Date et heure du signalement
            $table->dateTime('date_signalement');

            // Description du problème
            $table->text('description');

            // Statut du signalement
            $table->enum('statut', [
                'en_attente',
                'en_cours',
                'resolu'
            ])->default('en_attente');

            // Dates automatiques
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('signalements');
    }
};