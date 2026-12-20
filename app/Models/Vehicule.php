<?php

namespace App\Models;

use App\Services\AffectationService;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'immatriculation',
    'marque',
    'modele',
    'kilometrage',
    'etat',
])]
class Vehicule extends Model
{
    use HasFactory;

    protected $table = 'vehicules';

    protected function casts(): array
    {
        return [
            'kilometrage' => 'integer',
        ];
    }

    public function affectations(): HasMany
    {
        return $this->hasMany(Affectation::class, 'vehicule_id');
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class, 'vehicule_id');
    }

    public function signalements(): HasMany
    {
        return $this->hasMany(Signalement::class, 'vehicule_id');
    }

    /** Affectation en cours aujourd'hui (au plus une, grâce à la règle anti-chevauchement). */
    public function affectationEnCours(): ?Affectation
    {
        return AffectationService::enCours($this->affectations())
            ->with('conducteur')
            ->first();
    }

    public function nomComplet(): string
    {
        return "{$this->marque} {$this->modele}";
    }
}
