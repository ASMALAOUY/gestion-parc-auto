<?php

namespace App\Services;

use App\Models\Maintenance;
use App\Models\Vehicule;

/**
 * Règles métier des maintenances : cohérence entre le statut d'une intervention,
 * l'état du véhicule et le signalement à l'origine de l'intervention.
 */
class MaintenanceService
{
    /**
     * Un véhicule passe « en maintenance » dès qu'une intervention est en cours,
     * et redevient « disponible » quand il n'y en a plus (sans toucher à « hors service »).
     */
    public static function synchroniserVehicule(Vehicule $vehicule): void
    {
        $enCours = $vehicule->maintenances()->where('statut', 'en_cours')->exists();

        if ($enCours && $vehicule->etat === 'disponible') {
            $vehicule->update(['etat' => 'en_maintenance']);
        } elseif (! $enCours && $vehicule->etat === 'en_maintenance') {
            $vehicule->update(['etat' => 'disponible']);
        }
    }

    /**
     * À appeler après la création ou la modification d'une maintenance.
     * Retourne la liste des effets produits (utile pour les messages et les tests).
     */
    public static function apresEnregistrement(Maintenance $maintenance, bool $creation, ?string $ancienStatut): void
    {
        $maintenance->loadMissing('vehicule', 'signalement');
        $vehicule = $maintenance->vehicule;
        $lien = route('conducteur.maintenances');
        $libelle = "{$maintenance->type} ({$vehicule->immatriculation})";

        // Une intervention terminée porte toujours une date de réalisation.
        if ($maintenance->statut === 'terminee' && ! $maintenance->date_realisation) {
            $maintenance->update(['date_realisation' => today()]);
        }

        self::synchroniserVehicule($vehicule->fresh());

        // Notifications au conducteur concerné.
        if ($creation && $maintenance->statut === 'planifiee') {
            NotificationService::auConducteurDe(
                $vehicule,
                "Maintenance planifiée pour votre véhicule : {$libelle}, prévue le {$maintenance->date_prevue->format('d/m/Y')}.",
                $lien
            );
        }

        if ($maintenance->statut !== $ancienStatut) {
            $message = match ($maintenance->statut) {
                'en_cours' => "L'intervention « {$libelle} » a démarré : le véhicule est en maintenance.",
                'terminee' => "L'intervention « {$libelle} » est terminée.",
                'annulee' => "L'intervention « {$libelle} » a été annulée.",
                default => null,
            };

            if ($message && ! ($creation && $maintenance->statut === 'planifiee')) {
                NotificationService::auConducteurDe($vehicule, $message, $lien);
            }
        }

        // Le signalement lié suit l'avancement de l'intervention.
        $signalement = $maintenance->signalement;
        if ($signalement && $signalement->statut !== 'resolu') {
            if ($maintenance->statut === 'terminee') {
                $signalement->update(['statut' => 'resolu', 'resolu_le' => now()]);
                NotificationService::envoyer(
                    $signalement->conducteur_id,
                    "Votre signalement du {$signalement->date_signalement->format('d/m/Y')} est résolu (intervention terminée).",
                    route('conducteur.signalements.show', $signalement)
                );
            } elseif ($signalement->statut === 'en_attente' && in_array($maintenance->statut, ['planifiee', 'en_cours'], true)) {
                $signalement->update(['statut' => 'en_cours']);
                NotificationService::envoyer(
                    $signalement->conducteur_id,
                    "Votre signalement est pris en charge : une intervention « {$maintenance->type} » est prévue.",
                    route('conducteur.signalements.show', $signalement)
                );
            }
        }
    }
}
