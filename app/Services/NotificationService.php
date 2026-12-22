<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Vehicule;
use Illuminate\Support\Str;

/**
 * Notifications internes (table « notifications »).
 *
 * Quand une « clé » est fournie, une même notification n'est créée qu'une seule
 * fois par destinataire : c'est ce qui évite les rappels en double.
 */
class NotificationService
{
    public static function envoyer(User|int $destinataire, string $message, ?string $lien = null, ?string $cle = null): ?Notification
    {
        $userId = $destinataire instanceof User ? $destinataire->id : $destinataire;

        if ($cle && Notification::where('user_id', $userId)->where('cle', $cle)->exists()) {
            return null;
        }

        return Notification::create([
            'user_id' => $userId,
            'message' => Str::limit($message, 250),
            'lien' => $lien,
            'cle' => $cle,
            'date_creation' => now(),
            'est_lue' => false,
        ]);
    }

    /** Envoie la notification à tous les administrateurs actifs. */
    public static function auxAdmins(string $message, ?string $lien = null, ?string $cle = null): void
    {
        User::where('role', 'admin')->where('actif', true)->pluck('id')
            ->each(fn ($id) => self::envoyer($id, $message, $lien, $cle ? "{$cle}:{$id}" : null));
    }

    /** Prévient le conducteur qui a actuellement le véhicule (s'il y en a un). */
    public static function auConducteurDe(Vehicule $vehicule, string $message, ?string $lien = null, ?string $cle = null): void
    {
        $affectation = $vehicule->affectationEnCours();

        if ($affectation) {
            self::envoyer($affectation->conducteur_id, $message, $lien, $cle);
        }
    }
}
