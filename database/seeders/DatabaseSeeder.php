<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Ne pas insérer les données fictives en production
        if (!app()->environment('local', 'testing')) {
            return;
        }

        // Exécuter les Seeders dans le bon ordre
        $this->call([
            UserSeeder::class,
            VehiculeSeeder::class,
            AffectationSeeder::class,
            MaintenanceSeeder::class,
            SignalementSeeder::class,
            NotificationSeeder::class,
        ]);
    }
}