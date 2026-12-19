<?php

namespace App\Models;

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