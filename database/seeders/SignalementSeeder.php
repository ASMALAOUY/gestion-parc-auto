<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Signalement;
use App\Models\User;
use App\Models\Vehicule;

class SignalementSeeder extends Seeder
{
    public function run(): void
    {
        // Liste des signalements
        $signalements = [
            [
                'email' => 'conducteur1@example.test',
                'immatriculation' => 'TEST-001',
                'date_signalement' => '2026-12-15 09:00:00',
                'description' => 'Bruit anormal au niveau du moteur.',
                'statut' => 'en_attente',
            ],
            [
                'email' => 'conducteur2@example.test',
                'immatriculation' => 'TEST-002',
                'date_signalement' => '2026-12-08 11:30:00',
                'description' => 'Les pneus sont usés.',
                'statut' => 'resolu',
            ],
            [
                'email' => 'conducteur3@example.test',
                'immatriculation' => 'TEST-004',
                'date_signalement' => '2026-12-18 14:00:00',
                'description' => 'Problème au niveau des freins.',
                'statut' => 'en_cours',
            ],
        ];

        foreach ($signalements as $signalement) {

            // Récupérer le conducteur
            $conducteur = User::where(
                'email', $signalement['email']
            )->firstOrFail();

            // Récupérer le véhicule
            $vehicule = Vehicule::where(
                'immatriculation',
                $signalement['immatriculation']
            )->firstOrFail();

            // Enregistrer le signalement
            Signalement::firstOrCreate([
                'conducteur_id' => $conducteur->id,
                'vehicule_id' => $vehicule->id,
                'date_signalement' =>
                    $signalement['date_signalement'],
            ], [
                'description' => $signalement['description'],
                'statut' => $signalement['statut'],
            ]);
        }
    }
}