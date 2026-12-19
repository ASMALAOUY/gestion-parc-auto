<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Affectation;
use App\Models\User;
use App\Models\Vehicule;

class AffectationSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer les conducteurs
        $conducteur1 = User::where(
            'email', 'conducteur1@example.test'
        )->firstOrFail();

        $conducteur2 = User::where(
            'email', 'conducteur2@example.test'
        )->firstOrFail();

        $conducteur3 = User::where(
            'email', 'conducteur3@example.test'
        )->firstOrFail();

        // Récupérer les véhicules
        $vehicule1 = Vehicule::where(
            'immatriculation', 'TEST-001'
        )->firstOrFail();

        $vehicule2 = Vehicule::where(
            'immatriculation', 'TEST-002'
        )->firstOrFail();

        $vehicule4 = Vehicule::where(
            'immatriculation', 'TEST-004'
        )->firstOrFail();

        // Première affectation
        Affectation::firstOrCreate([
            'vehicule_id' => $vehicule1->id,
            'conducteur_id' => $conducteur1->id,
            'date_debut' => '2026-12-01',
        ], [
            'date_fin' => null,
        ]);

        // Deuxième affectation
        Affectation::firstOrCreate([
            'vehicule_id' => $vehicule2->id,
            'conducteur_id' => $conducteur2->id,
            'date_debut' => '2026-12-05',
        ], [
            'date_fin' => null,
        ]);

        // Troisième affectation
        Affectation::firstOrCreate([
            'vehicule_id' => $vehicule4->id,
            'conducteur_id' => $conducteur3->id,
            'date_debut' => '2026-12-10',
        ], [
            'date_fin' => null,
        ]);
    }
}