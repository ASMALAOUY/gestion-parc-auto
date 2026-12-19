<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'message',
    'date_creation',
    'est_lue'
])]
class Notification extends Model
{
    use HasFactory;

    // Nom de la table
    protected $table = 'notifications';

    // Conversion automatique des attributs
    protected function casts(): array
    {
        return [
            'date_creation' => 'datetime',
            'est_lue' => 'boolean',
        ];
    }

    // Relation avec l'utilisateur
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}