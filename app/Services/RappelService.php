<?php

namespace App\Services;

use App\Models\Maintenance;

/**
 * Notifications d'échéance : interventions qui approchent ou qui sont en retard.
 * Idempotent grâce aux clés anti-doublon : peut être lancé aussi souvent qu'on veut
 * (commande planifiée chaque jour + à l'ouverture des tableaux de bord).
 */
class RappelService
{
    public const DELAI_JOURS = 3;

    /** @return int nombre de notifications créées */
    public static function executer(): int
    {
        $avant = \App\Models\Notification::count();

        $maintenances = Maintenance::query()
            ->where('statut', 'planifiee')
            ->whereDate('date_prevue', '<=', today()->addDays(self::DELAI_JOURS))
            ->with('vehicule')
            ->get();

        foreach ($maintenances as $m) {
            $libelle = "{$m->type} ({$m->vehicule->immatriculation})";
            $date = $m->date_prevue->format('d/m/Y');

            if ($m->date_prevue->lt(today())) {
                NotificationService::auxAdmins(
                    "Maintenance en retard : {$libelle} était prévue le {$date}.",
                    route('admin.maintenances.show', $m),
                    "retard:{$m->id}"
                );
                NotificationService::auConducteurDe(
                    $m->vehicule,
                    "La maintenance « {$libelle} » prévue le {$date} n'a pas encore eu lieu.",
                    route('conducteur.maintenances'),
                    "retard:{$m->id}"
                );
            } else {
                $quand = $m->date_prevue->isToday() ? "aujourd'hui" : ($m->date_prevue->isTomorrow() ? 'demain' : "le {$date}");
                NotificationService::auxAdmins(
                    "Échéance proche : {$libelle} est prévue {$quand}.",
                    route('admin.maintenances.show', $m),
                    "echeance:{$m->id}"
                );
                NotificationService::auConducteurDe(
                    $m->vehicule,
                    "Rappel : maintenance « {$libelle} » prévue {$quand}.",
                    route('conducteur.maintenances'),
                    "echeance:{$m->id}"
                );
            }
        }

        return \App\Models\Notification::count() - $avant;
    }
}
