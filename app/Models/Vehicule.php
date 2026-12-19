<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'immatriculation',
    'marque',
    'modele',
    'kilometrage',
    'etat'
])]
class Vehicule extends Model
{
    use HasFactory;

    // Nom de la table
    protected $table = 'vehicules';

    // Conversion du kilométrage en entier
    protected function casts(): array
    {
        return [
            'kilometrage' => 'integer',
        ];
    }

    // Relation avec les affectations
    public function affectations(): HasMany
    {
        return $this->hasMany(Affectation::class, 'vehicule_id');
    }

    // Relation avec les maintenances
    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class, 'vehicule_id');
    }

    // Relation avec les signalements
    public function signalements(): HasMany
    {
        return $this->hasMany(Signalement::class, 'vehicule_id');
    }
}