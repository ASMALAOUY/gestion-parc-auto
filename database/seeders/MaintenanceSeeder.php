<?php

namespace Database\Seeders;

use App\Models\Maintenance;
use App\Models\User;
use App\Models\Vehicule;
use Illuminate\Database\Seeder;

class MaintenanceSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $v = Vehicule::orderBy('id')->get()->values();

        // [véhicule, type, date prévue (jours), statut, coût, description]
        $lignes = [
            // Historique : alimente les graphiques de coûts sur 6 mois.
            [0, 'Vidange', -165, 'terminee', 480, 'Huile 5W30 et filtre.'],
            [1, 'Changement des pneus', -140, 'terminee', 2200, 'Quatre pneus neufs.'],
            [2, 'Révision générale', -118, 'terminee', 1650, 'Révision des 90 000 km.'],
            [3, 'Freins', -96, 'terminee', 1320, 'Plaquettes et disques avant.'],
            [4, 'Contrôle technique', -75, 'terminee', 350, null],
            [7, 'Vidange', -58, 'terminee', 520, null],
            [8, 'Batterie', -41, 'terminee', 900, 'Batterie 70Ah.'],
            [9, 'Climatisation', -29, 'terminee', 760, 'Recharge et contrôle des fuites.'],
            [0, 'Freins', -20, 'terminee', 1480, null],
            [2, 'Changement des pneus', -9, 'terminee', 3100, null],
            // En cours : le véhicule est en maintenance.
            [5, 'Réparation moteur', -3, 'en_cours', 3500, 'Remplacement de la courroie et du joint de culasse.'],
            // À venir et en retard : déclenchent les rappels.
            [3, 'Vidange', 2, 'planifiee', 450, null],
            [7, 'Révision générale', 9, 'planifiee', 1500, null],
            [1, 'Contrôle technique', -2, 'planifiee', 350, 'À passer avant la fin du mois.'],
            [4, 'Carrosserie', 25, 'planifiee', 2800, null],
            [6, 'Réparation moteur', -50, 'annulee', 0, 'Véhicule trop ancien : mise hors service.'],
        ];

        foreach ($lignes as [$i, $type, $jours, $statut, $cout, $description]) {
            $date = today()->addDays($jours);

            Maintenance::firstOrCreate(
                ['vehicule_id' => $v[$i]->id, 'type' => $type, 'date_prevue' => $date->toDateString()],
                [
                    'admin_id' => $admin->id,
                    'description' => $description,
                    'date_realisation' => $statut === 'terminee' ? $date->toDateString() : null,
                    'cout' => $cout,
                    'statut' => $statut,
                ]
            );
        }
    }
}
