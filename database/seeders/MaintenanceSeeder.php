<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Maintenance;
use App\Models\User;
use App\Models\Vehicule;

class MaintenanceSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer l'administrateur
        $admin = User::where(
            'email', 'admin@example.test'
        )->firstOrFail();

        // Liste des maintenances
        $maintenances = [
            [
                'immatriculation' => 'TEST-001',
                'type' => 'Vidange',
                'date_prevue' => '2026-12-25',
                'cout' => 450.00,
                'statut' => 'planifiee',
            ],
            [
                'immatriculation' => 'TEST-003',
                'type' => 'Réparation moteur',
                'date_prevue' => '2026-12-18',
                'cout' => 3500.00,
                'statut' => 'en_cours',
            ],
            [
                'immatriculation' => 'TEST-002',
                'type' => 'Changement des pneus',
                'date_prevue' => '2026-12-10',
                'cout' => 2200.00,
                'statut' => 'terminee',
            ],
            [
                'immatriculation' => 'TEST-005',
                'type' => 'Révision générale',
                'date_prevue' => '2026-12-15',
                'cout' => 0.00,
                'statut' => 'annulee',
            ],
        ];

        foreach ($maintenances as $maintenance) {

            // Récupérer le véhicule concerné
            $vehicule = Vehicule::where(
                'immatriculation',
                $maintenance['immatriculation']
            )->firstOrFail();

            // Enregistrer la maintenance
            Maintenance::firstOrCreate([
                'vehicule_id' => $vehicule->id,
                'type' => $maintenance['type'],
                'date_prevue' => $maintenance['date_prevue'],
            ], [
                'admin_id' => $admin->id,
                'cout' => $maintenance['cout'],
                'statut' => $maintenance['statut'],
            ]);
        }
    }
}