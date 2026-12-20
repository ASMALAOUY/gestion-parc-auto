<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {

            // Clé primaire
            $table->id();

            // Clé étrangère vers les utilisateurs
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Contenu de la notification
            $table->string('message', 255);

            // Date et heure de création
            $table->dateTime('date_creation');

            // État de lecture
            $table->boolean('est_lue')->default(false);

            // Dates automatiques
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};