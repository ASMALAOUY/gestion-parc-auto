<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'vehicule_id',
    'admin_id',
    'signalement_id',
    'type',
    'description',
    'date_prevue',
    'date_realisation',
    'cout',
    'statut',
])]
class Maintenance extends Model
{
    use HasFactory;

    protected $table = 'maintenances';

    /** Statuts possibles : clé => [libellé, couleur du badge]. */
    public const STATUTS = [
        'planifiee' => ['Planifiée', 'violet'],
        'en_cours' => ['En cours', 'amber'],
        'terminee' => ['Terminée', 'emerald'],
        'annulee' => ['Annulée', 'slate'],
    ];

    /** Types d'entretien proposés dans le formulaire (le champ reste libre). */
    public const TYPES = [
        'Vidange', 'Révision générale', 'Changement des pneus', 'Freins',
        'Batterie', 'Contrôle technique', 'Climatisation', 'Réparation moteur',
        'Carrosserie', 'Autre',
    ];

    protected function casts(): array
    {
        return [
            'date_prevue' => 'date',
            'date_realisation' => 'date',
            'cout' => 'decimal:2',
        ];
    }

    public function vehicule(): BelongsTo
    {
        return $this->belongsTo(Vehicule::class, 'vehicule_id');
    }

    public function administrateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function signalement(): BelongsTo
    {
        return $this->belongsTo(Signalement::class, 'signalement_id');
    }

    public function libelleStatut(): string
    {
        return self::STATUTS[$this->statut][0] ?? $this->statut;
    }

    /** Planifiée et dont la date prévue est dépassée. */
    public function estEnRetard(): bool
    {
        return in_array($this->statut, ['planifiee', 'en_cours'], true)
            && $this->date_prevue->lt(today());
    }

    /** Maintenances qui ne sont ni terminées ni annulées. */
    public function scopeActives(Builder $query): Builder
    {
        return $query->whereIn('statut', ['planifiee', 'en_cours']);
    }
}
