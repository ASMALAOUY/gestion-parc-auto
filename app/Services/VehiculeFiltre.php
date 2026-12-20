<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

/**
 * Recherche multicritère des véhicules (liste à l'écran et export Excel).
 * Critères : texte libre, marque, état / disponibilité.
 */
class VehiculeFiltre
{
    public static function appliquer(Builder $query, ?string $recherche, ?string $etat, ?string $marque = null): Builder
    {
        $recherche = trim((string) $recherche);

        return $query
            ->when($recherche !== '', function ($q) use ($recherche) {
                $q->where(function ($q) use ($recherche) {
                    $q->where('immatriculation', 'like', "%{$recherche}%")
                        ->orWhere('marque', 'like', "%{$recherche}%")
                        ->orWhere('modele', 'like', "%{$recherche}%");
                });
            })
            ->when($marque, fn ($q) => $q->where('marque', $marque))
            // « Disponible » = libre, « Affecté » = a une affectation en cours (déduit, pas stocké en base).
            ->when($etat === 'disponible', fn ($q) => $q->where('etat', 'disponible')
                ->whereDoesntHave('affectations', fn ($a) => AffectationService::enCours($a)))
            ->when($etat === 'affecte', fn ($q) => $q->where('etat', 'disponible')
                ->whereHas('affectations', fn ($a) => AffectationService::enCours($a)))
            ->when(in_array($etat, ['en_maintenance', 'hors_service'], true), fn ($q) => $q->where('etat', $etat));
    }
}
