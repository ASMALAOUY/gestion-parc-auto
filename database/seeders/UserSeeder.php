<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Sécurité : uniquement en développement ou en test
        if (!app()->environment('local', 'testing')) {
            return;
        }

        // Création de l'administrateur
        $admin = User::firstOrNew([
            'email' => 'admin@example.test',
        ]);

        if (!$admin->exists) {
            $admin->password = Str::random(24);
        }

        $admin->name = 'Administrateur Test';
        $admin->telephone = '0600000001';
        $admin->role = 'admin';
        $admin->actif = true;
        $admin->save();

        // Création des trois conducteurs
        for ($i = 1; $i <= 3; $i++) {

            $conducteur = User::firstOrNew([
                'email' => "conducteur$i@example.test",
            ]);

            if (!$conducteur->exists) {
                $conducteur->password = Str::random(24);
            }

            $conducteur->name = "Conducteur $i";
            $conducteur->telephone = "061000000$i";
            $conducteur->role = 'conducteur';
            $conducteur->actif = true;
            $conducteur->save();
        }
    }
}