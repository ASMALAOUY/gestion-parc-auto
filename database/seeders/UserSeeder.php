<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Comptes de démonstration (développement uniquement).
 * Mot de passe de tous les comptes : « password ».
 */
class UserSeeder extends Seeder
{
    public const MOT_DE_PASSE = 'password';

    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $comptes = [
            ['admin@example.test', 'Amina Responsable', '0600000001', 'admin', true],
            ['conducteur1@example.test', 'Youssef Benali', '0610000001', 'conducteur', true],
            ['conducteur2@example.test', 'Salma El Idrissi', '0610000002', 'conducteur', true],
            ['conducteur3@example.test', 'Karim Amrani', '0610000003', 'conducteur', true],
            ['conducteur4@example.test', 'Fatima Zahra Tazi', '0610000004', 'conducteur', true],
            ['conducteur5@example.test', 'Omar Bennani', '0610000005', 'conducteur', true],
            ['conducteur6@example.test', 'Nadia Cherkaoui', '0610000006', 'conducteur', false],
        ];

        foreach ($comptes as [$email, $nom, $tel, $role, $actif]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->name = $nom;
            $user->telephone = $tel;
            $user->password = self::MOT_DE_PASSE;
            $user->role = $role;
            $user->actif = $actif;
            $user->email_verified_at = now();
            $user->save();
        }
    }
}
