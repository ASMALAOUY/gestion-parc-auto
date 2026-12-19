<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'vehicule_id',
    'admin_id',
    'type',
    'date_prevue',
    'cout',
    'statut'
])]
class Maintenance extends Model
{
    use HasFactory;

    // Nom de la table
    protected $table = 'maintenances';

    // Conversion automatique des attributs
    protected function casts(): array
    {
        return [
            'date_prevue' => 'date',
            'cout' => 'decimal:2',
        ];
    }

    // Relation avec le véhicule
    public function vehicule(): BelongsTo
    {
        return $this->belongsTo(Vehicule::class, 'vehicule_id');
    }

    // Relation avec l'administrateur
    public function administrateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}