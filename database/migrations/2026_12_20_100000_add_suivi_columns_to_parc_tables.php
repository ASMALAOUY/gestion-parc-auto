<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Maintenances : détail de l'intervention, date de réalisation et signalement d'origine.
        Schema::table('maintenances', function (Blueprint $table) {
            $table->text('description')->nullable()->after('type');
            $table->date('date_realisation')->nullable()->after('date_prevue');
            $table->foreignId('signalement_id')->nullable()->after('admin_id')
                ->constrained('signalements')->nullOnDelete();
        });

        // Signalements : réponse de l'administrateur et date de résolution.
        Schema::table('signalements', function (Blueprint $table) {
            $table->text('commentaire_admin')->nullable()->after('statut');
            $table->dateTime('resolu_le')->nullable()->after('commentaire_admin');
        });

        // Notifications internes : lien vers la page concernée et clé anti-doublon.
        Schema::table('notifications', function (Blueprint $table) {
            $table->string('lien')->nullable()->after('message');
            $table->string('cle', 120)->nullable()->after('lien')->index();
        });

        // Personnalisation du tableau de bord (widgets affichés).
        Schema::table('users', function (Blueprint $table) {
            $table->json('dashboard_prefs')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('dashboard_prefs'));
        Schema::table('notifications', fn (Blueprint $t) => $t->dropColumn(['lien', 'cle']));
        Schema::table('signalements', fn (Blueprint $t) => $t->dropColumn(['commentaire_admin', 'resolu_le']));
        Schema::table('maintenances', function (Blueprint $t) {
            $t->dropConstrainedForeignId('signalement_id');
            $t->dropColumn(['description', 'date_realisation']);
        });
    }
};
