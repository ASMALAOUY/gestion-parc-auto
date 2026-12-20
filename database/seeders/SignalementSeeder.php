<?php

namespace Database\Seeders;

use App\Models\Signalement;
use App\Models\User;
use App\Models\Vehicule;
use Illuminate\Database\Seeder;

class SignalementSeeder extends Seeder
{
    public function run(): void
    {
        $v = Vehicule::orderBy('id')->get()->values();
        $c = User::where('role', 'conducteur')->orderBy('id')->get()->values();

        // [véhicule, conducteur, il y a (heures), description, statut, réponse]
        $lignes = [
            [0, 3, 5, "Le voyant de température moteur s'allume par intermittence en ville.", 'en_attente', null],
            [2, 2, 30, 'Bruit de frottement à droite au freinage, surtout en descente.', 'en_cours', 'Un contrôle des freins est prévu cette semaine.'],
            [3, 4, 70, 'Pneu arrière gauche qui perd de la pression chaque jour.', 'en_attente', null],
            [7, 0, 200, 'Climatisation qui ne refroidit plus.', 'resolu', 'Recharge effectuée, tout est rentré dans l\'ordre.'],
            [1, 1, 400, 'Essuie-glace avant côté conducteur abîmé.', 'resolu', 'Balai remplacé.'],
        ];

        foreach ($lignes as [$vi, $ci, $heures, $texte, $statut, $reponse]) {
            Signalement::firstOrCreate(
                ['vehicule_id' => $v[$vi]->id, 'conducteur_id' => $c[$ci]->id, 'description' => $texte],
                [
                    'date_signalement' => now()->subHours($heures),
                    'statut' => $statut,
                    'commentaire_admin' => $reponse,
                    'resolu_le' => $statut === 'resolu' ? now()->subHours(max($heures - 24, 1)) : null,
                ]
            );
        }
    }
}
