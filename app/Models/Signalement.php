<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'vehicule_id',
    'conducteur_id',
    'date_signalement',
    'description',
    'statut',
    'commentaire_admin',
    'resolu_le',
])]
class Signalement extends Model
{
    use HasFactory;

    protected $table = 'signalements';

    /** Statuts possibles : clé => [libellé, couleur du badge]. */
    public const STATUTS = [
        'en_attente' => ['En attente', 'rose'],
        'en_cours' => ['Pris en charge', 'amber'],
        'resolu' => ['Résolu', 'emerald'],
    ];

    protected function casts(): array
    {
        return [
            'date_signalement' => 'datetime',
            'resolu_le' => 'datetime',
        ];
    }

    public function vehicule(): BelongsTo
    {
        return $this->belongsTo(Vehicule::class, 'vehicule_id');
    }

    public function conducteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'conducteur_id');
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class, 'signalement_id');
    }

    public function libelleStatut(): string
    {
        return self::STATUTS[$this->statut][0] ?? $this->statut;
    }
}
