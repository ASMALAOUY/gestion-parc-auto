<?php

namespace Database\Seeders;

use App\Models\Affectation;
use App\Models\User;
use App\Models\Vehicule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Jeu de données de démonstration pour la gestion du parc.
 * Lancer avec : php artisan db:seed --class=ParcDemoSeeder
 * Peut être relancé sans créer de doublons.
 */
class ParcDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        // 10 véhicules
        $vehicules = [
            ['DEMO-01', 'Renault', 'Clio', 38200, 'disponible'],
            ['DEMO-02', 'Dacia', 'Logan', 71500, 'disponible'],
            ['DEMO-03', 'Peugeot', 'Partner', 94300, 'disponible'],
            ['DEMO-04', 'Toyota', 'Hilux', 52800, 'disponible'],
            ['DEMO-05', 'Ford', 'Transit', 128400, 'disponible'],
            ['DEMO-06', 'Dacia', 'Duster', 66100, 'en_maintenance'],
            ['DEMO-07', 'Renault', 'Master', 187000, 'hors_service'],
            ['DEMO-08', 'Toyota', 'Corolla', 24900, 'disponible'],
            ['DEMO-09', 'Peugeot', '208', 45600, 'disponible'],
            ['DEMO-10', 'Renault', 'Kangoo', 83700, 'disponible'],
        ];

        $v = [];
        foreach ($vehicules as $i => [$immat, $marque, $modele, $km, $etat]) {
            $v[$i + 1] = Vehicule::firstOrCreate(
                ['immatriculation' => $immat],
                ['marque' => $marque, 'modele' => $modele, 'kilometrage' => $km, 'etat' => $etat]
            );
        }

        // 6 conducteurs (le dernier est désactivé)
        $noms = ['Youssef Benali', 'Salma El Idrissi', 'Karim Amrani', 'Fatima Zahra Tazi', 'Omar Bennani', 'Nadia Cherkaoui'];
        $c = [];
        foreach ($noms as $i => $nom) {
            $n = $i + 1;
            $user = User::firstOrNew(['email' => "demo.conducteur{$n}@example.test"]);

            if (! $user->exists) {
                $user->password = Str::random(24);
            }

            $user->name = $nom;
            $user->telephone = sprintf('06 1%d 00 00 0%d', $n, $n);
            $user->role = 'conducteur';
            $user->actif = $n < 6;
            $user->email_verified_at = now();
            $user->save();

            $c[$n] = $user;
        }

        // Affectations : [véhicule, conducteur, début (jours), fin (jours ou null)]
        // Aucune ne se chevauche, pour respecter les règles métier.
        $affectations = [
            [1, 1, -90, -40],
            [1, 2, -30, null],  // en cours, sans fin
            [2, 3, -50, -10],
            [2, 3, 5, 30],      // à venir
            [3, 4, -15, 10],    // en cours, avec fin
            [4, 5, -5, null],   // en cours, sans fin
        ];

        foreach ($affectations as [$vi, $ci, $debut, $fin]) {
            if (Affectation::where('vehicule_id', $v[$vi]->id)->where('conducteur_id', $c[$ci]->id)->exists()) {
                continue;
            }

            Affectation::create([
                'vehicule_id' => $v[$vi]->id,
                'conducteur_id' => $c[$ci]->id,
                'date_debut' => today()->addDays($debut),
                'date_fin' => $fin === null ? null : today()->addDays($fin),
            ]);
        }
    }
}
