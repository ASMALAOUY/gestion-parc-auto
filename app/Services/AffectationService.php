<?php

namespace App\Services;

use App\Models\Affectation;

/**
 * Règles métier des affectations (véhicule <-> conducteur).
 *
 * Une affectation sans date de fin est considérée comme « ouverte » :
 * elle occupe le véhicule et le conducteur sans limite de durée.
 */
class AffectationService
{
    /**
     * Restreint une requête (ou une relation) aux affectations en cours aujourd'hui.
     *
     * @param  \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Relations\Relation  $query
     */
    public static function enCours($query)
    {
        return $query
            ->whereDate('date_debut', '<=', today())
            ->where(function ($q) {
                $q->whereNull('date_fin')->orWhereDate('date_fin', '>=', today());
            });
    }

    /**
     * Cherche une affectation du véhicule qui chevauche la période demandée.
     */
    public static function conflitVehicule(int $vehiculeId, string $debut, ?string $fin, ?int $ignorerId = null): ?Affectation
    {
        return self::chercherConflit('vehicule_id', $vehiculeId, $debut, $fin, $ignorerId);
    }

    /**
     * Cherche une affectation du conducteur qui chevauche la période demandée.
     */
    public static function conflitConducteur(int $conducteurId, string $debut, ?string $fin, ?int $ignorerId = null): ?Affectation
    {
        return self::chercherConflit('conducteur_id', $conducteurId, $debut, $fin, $ignorerId);
    }

    private static function chercherConflit(string $colonne, int $id, string $debut, ?string $fin, ?int $ignorerId): ?Affectation
    {
        return Affectation::query()
            ->where($colonne, $id)
            ->when($ignorerId, fn ($q) => $q->where('id', '!=', $ignorerId))
            // L'existante se termine après le début demandé (ou n'a pas de fin)…
            ->where(function ($q) use ($debut) {
                $q->whereNull('date_fin')->orWhereDate('date_fin', '>=', $debut);
            })
            // …et commence avant la fin demandée (si la nouvelle a une fin).
            ->when($fin, fn ($q) => $q->whereDate('date_debut', '<=', $fin))
            ->orderBy('date_debut')
            ->first();
    }

    /**
     * Décrit une période en français pour les messages d'erreur.
     */
    public static function periode(Affectation $affectation): string
    {
        $debut = $affectation->date_debut->format('d/m/Y');

        return $affectation->date_fin
            ? "du {$debut} au {$affectation->date_fin->format('d/m/Y')}"
            : "depuis le {$debut} (sans date de fin)";
    }
}
