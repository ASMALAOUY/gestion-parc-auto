<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affectations', function (Blueprint $table) {

            // Clé primaire
            $table->id();

            // Clé étrangère vers la table vehicules
            $table->foreignId('vehicule_id')
                  ->constrained('vehicules')
                  ->restrictOnDelete();

            // Clé étrangère vers la table users
            $table->foreignId('conducteur_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Dates de l'affectation
            $table->date('date_debut');
            $table->date('date_fin')->nullable();

            // Dates automatiques
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affectations');
    }
};