<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\User;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        // Liste des notifications
        $notifications = [
            [
                'email' => 'admin@example.test',
                'message' => 'Un nouveau signalement a été déclaré.',
                'date_creation' => '2026-12-15 09:05:00',
                'est_lue' => false,
            ],
            [
                'email' => 'conducteur1@example.test',
                'message' => 'Une vidange est prévue pour votre véhicule.',
                'date_creation' => '2026-12-19 10:00:00',
                'est_lue' => false,
            ],
            [
                'email' => 'conducteur2@example.test',
                'message' => 'Votre maintenance est terminée.',
                'date_creation' => '2026-12-10 16:00:00',
                'est_lue' => true,
            ],
            [
                'email' => 'conducteur3@example.test',
                'message' => 'Votre signalement est en cours de traitement.',
                'date_creation' => '2026-12-18 15:00:00',
                'est_lue' => false,
            ],
            [
                'email' => 'admin@example.test',
                'message' => 'Une maintenance est planifiée.',
                'date_creation' => '2026-12-19 10:05:00',
                'est_lue' => true,
            ],
        ];

        foreach ($notifications as $notification) {

            // Récupérer le destinataire
            $user = User::where(
                'email', $notification['email']
            )->firstOrFail();

            // Enregistrer la notification
            Notification::firstOrCreate([
                'user_id' => $user->id,
                'message' => $notification['message'],
                'date_creation' => $notification['date_creation'],
            ], [
                'est_lue' => $notification['est_lue'],
            ]);
        }
    }
}