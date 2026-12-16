<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public $timestamps = false;

    protected $fillable = [
        'nom',
        'sexe',
        'age',
        'photo',
        'email',
        'telephone',
        'mode_notification',
        'statut',
        'role',
        'date_inscription',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'date_inscription' => 'datetime',
    ];

    /**
     * Relation avec les tâches de l'utilisateur.
     */
    public function taches(): HasMany
    {
        return $this->hasMany(Tache::class);
    }

    /**
     * Relation avec l'historique de l'utilisateur.
     */
    public function historiques(): HasMany
    {
        return $this->hasMany(Historique::class);
    }

    /**
     * Relation avec les notifications de l'utilisateur.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Détermine si le modèle utilise des IDs numériques.
     * Nécessaire pour autoriser les IDs explicitement assignés lors du seeding.
     */
    public function getKeyType(): string
    {
        return 'int';
    }

    /**
     * Détermine si les IDs sont incrémentés automatiquement.
     * True pour les utilisateurs normaux, mais les seeders peuvent assigner manuellement.
     */
    public $incrementing = true;
}
