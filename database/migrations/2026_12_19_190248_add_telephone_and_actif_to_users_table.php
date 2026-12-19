<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Numéro de téléphone de l'utilisateur
            $table->string('telephone', 20)->nullable();

            // État du compte utilisateur
            $table->boolean('actif')->default(true);

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Supprimer les deux colonnes
            $table->dropColumn(['telephone', 'actif']);

        });
    }
};