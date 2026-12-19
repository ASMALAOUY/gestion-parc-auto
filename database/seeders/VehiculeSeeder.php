<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vehicule;

class VehiculeSeeder extends Seeder
{
    public function run(): void
    {
        // Liste des véhicules de test
        $vehicules = [
            [
                'immatriculation' => 'TEST-001',
                'marque' => 'Renault',
                'modele' => 'Clio',
                'kilometrage' => 45000,
                'etat' => 'disponible',
            ],
            [
                'immatriculation' => 'TEST-002',
                'marque' => 'Dacia',
                'modele' => 'Logan',
                'kilometrage' => 62000,
                'etat' => 'disponible',
            ],
            [
                'immatriculation' => 'TEST-003',
                'marque' => 'Peugeot',
                'modele' => '208',
                'kilometrage' => 78000,
                'etat' => 'en_maintenance',
            ],
            [
                'immatriculation' => 'TEST-004',
                'marque' => 'Toyota',
                'modele' => 'Hilux',
                'kilometrage' => 35000,
                'etat' => 'disponible',
            ],
            [
                'immatriculation' => 'TEST-005',
                'marque' => 'Ford',
                'modele' => 'Transit',
                'kilometrage' => 150000,
                'etat' => 'hors_service',
            ],
        ];

        // Enregistrer les véhicules sans duplication
        foreach ($vehicules as $vehicule) {
            Vehicule::firstOrCreate(
                ['immatriculation' => $vehicule['immatriculation']],
                $vehicule
            );
        }
    }
}