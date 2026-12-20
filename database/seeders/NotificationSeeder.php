<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\NotificationService;
use App\Services\RappelService;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $conducteur = User::where('email', 'conducteur4@example.test')->first();

        NotificationService::envoyer($admin, 'Bienvenue sur Parc Auto : votre parc est prêt.', route('admin.dashboard'), 'bienvenue');

        if ($conducteur) {
            NotificationService::envoyer($conducteur, 'Un véhicule vous a été affecté. Bonne route !', route('conducteur.vehicule'), 'bienvenue');
        }

        // Rappels d'échéance et de retard pour les maintenances de démonstration.
        RappelService::executer();
    }
}
