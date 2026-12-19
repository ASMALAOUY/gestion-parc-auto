<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'vehicule_id',
    'conducteur_id',
    'date_signalement',
    'description',
    'statut'
])]
class Signalement extends Model
{
    use HasFactory;

    // Nom de la table
    protected $table = 'signalements';

    // Conversion automatique de la date
    protected function casts(): array
    {
        return [
            'date_signalement' => 'datetime',
        ];
    }

    // Relation avec le véhicule
    public function vehicule(): BelongsTo
    {
        return $this->belongsTo(Vehicule::class, 'vehicule_id');
    }

    // Relation avec le conducteur
    public function conducteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'conducteur_id');
    }
}