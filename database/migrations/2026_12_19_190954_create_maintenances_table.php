<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {

            // Clé primaire
            $table->id();

            // Clé étrangère vers les véhicules
            $table->foreignId('vehicule_id')
                  ->constrained('vehicules')
                  ->restrictOnDelete();

            // Clé étrangère vers les administrateurs
            $table->foreignId('admin_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Informations de la maintenance
            $table->string('type', 100);
            $table->date('date_prevue');

            // Coût de la maintenance
            $table->decimal('cout', 10, 2)->default(0);

            // Statut de la maintenance
            $table->enum('statut', [
                'planifiee',
                'en_cours',
                'terminee',
                'annulee'
            ])->default('planifiee');

            // Dates automatiques
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};