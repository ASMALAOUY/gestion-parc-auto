<?php

namespace Database\Seeders;

use App\Models\Affectation;
use App\Models\User;
use App\Models\Vehicule;
use Illuminate\Database\Seeder;

class AffectationSeeder extends Seeder
{
    public function run(): void
    {
        $v = Vehicule::orderBy('id')->pluck('id')->values();
        $c = User::where('role', 'conducteur')->orderBy('id')->pluck('id')->values();

        // [véhicule, conducteur, début (jours), fin (jours ou null)] : aucune ne se chevauche.
        $lignes = [
            [0, 0, -120, -45],
            [0, 3, -30, null],   // Clio → Fatima Zahra, en cours
            [1, 1, -60, -10],
            [1, 1, 5, 40],       // à venir
            [2, 2, -15, 20],     // Partner → Karim, en cours
            [3, 4, -5, null],    // Hilux → Omar, en cours
            [7, 0, -9, null],    // Corolla → Youssef, en cours
        ];

        foreach ($lignes as [$vi, $ci, $debut, $fin]) {
            Affectation::firstOrCreate(
                ['vehicule_id' => $v[$vi], 'conducteur_id' => $c[$ci], 'date_debut' => today()->addDays($debut)->toDateString()],
                ['date_fin' => $fin === null ? null : today()->addDays($fin)->toDateString()]
            );
        }
    }
}
