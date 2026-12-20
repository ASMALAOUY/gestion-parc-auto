<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicules', function (Blueprint $table) {

            // Clé primaire
            $table->id();

            // Informations du véhicule
            $table->string('immatriculation', 30)->unique();
            $table->string('marque', 60);
            $table->string('modele', 60);

            // Kilométrage du véhicule
            $table->unsignedInteger('kilometrage')->default(0);

            // État du véhicule
            $table->enum('etat', [
                'disponible',
                'en_maintenance',
                'hors_service'
            ])->default('disponible');

            // Dates de création et de modification
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicules');
    }
};