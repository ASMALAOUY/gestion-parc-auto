<?php

namespace Database\Seeders;

use App\Models\Vehicule;
use Illuminate\Database\Seeder;

class VehiculeSeeder extends Seeder
{
    public function run(): void
    {
        $vehicules = [
            ['24571-A-6', 'Renault', 'Clio', 38200, 'disponible'],
            ['31820-B-6', 'Dacia', 'Logan', 71500, 'disponible'],
            ['18344-D-6', 'Peugeot', 'Partner', 94300, 'disponible'],
            ['52019-A-6', 'Toyota', 'Hilux', 52800, 'disponible'],
            ['77213-H-6', 'Ford', 'Transit', 128400, 'disponible'],
            ['40688-B-6', 'Dacia', 'Duster', 66100, 'en_maintenance'],
            ['12950-E-6', 'Renault', 'Master', 187000, 'hors_service'],
            ['63377-A-6', 'Toyota', 'Corolla', 24900, 'disponible'],
            ['29104-D-6', 'Peugeot', '208', 45600, 'disponible'],
            ['85561-B-6', 'Renault', 'Kangoo', 83700, 'disponible'],
        ];

        foreach ($vehicules as [$immat, $marque, $modele, $km, $etat]) {
            Vehicule::updateOrCreate(
                ['immatriculation' => $immat],
                ['marque' => $marque, 'modele' => $modele, 'kilometrage' => $km, 'etat' => $etat]
            );
        }
    }
}
