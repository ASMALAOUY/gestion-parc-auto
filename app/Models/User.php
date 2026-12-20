<?php

namespace App\Models;

use App\Services\AffectationService;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'telephone'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Conversion automatique des attributs
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'actif' => 'boolean',
            'inscription_en_attente' => 'boolean',
            'dashboard_prefs' => 'array',
        ];
    }

    // Vérifier si l'utilisateur est un administrateur
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Vérifier si l'utilisateur est un conducteur
    public function isConducteur(): bool
    {
        return $this->role === 'conducteur';
    }

    // Conducteur qui s'est inscrit et attend la validation de l'administrateur
    public function enAttenteValidation(): bool
    {
        return (bool) $this->inscription_en_attente;
    }

    // Initiales affichées dans l'avatar
    public function initiales(): string
    {
        $mots = preg_split('/\s+/', trim($this->name)) ?: [];

        return mb_strtoupper(collect($mots)->take(2)->map(fn ($m) => mb_substr($m, 0, 1))->implode(''));
    }

    // Affectation en cours aujourd'hui (conducteur)
    public function affectationEnCours(): ?Affectation
    {
        return AffectationService::enCours($this->affectations())
            ->with('vehicule')
            ->orderByDesc('date_debut')
            ->first();
    }

    // Véhicule actuellement confié au conducteur
    public function vehiculeActuel(): ?Vehicule
    {
        return $this->affectationEnCours()?->vehicule;
    }

    // Relation avec les affectations
    public function affectations(): HasMany
    {
        return $this->hasMany(Affectation::class, 'conducteur_id');
    }

    // Relation avec les maintenances
    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class, 'admin_id');
    }

    // Relation avec les signalements
    public function signalements(): HasMany
    {
        return $this->hasMany(Signalement::class, 'conducteur_id');
    }

    // Relation avec nos notifications internes
    public function notificationsInternes(): HasMany
    {
        return $this->hasMany(Notification::class, 'user_id');
    }
}