<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    public $timestamps = false;

    use HasFactory;

    protected $table = 'notification';

    public $incrementing = true;
    public $keyType = 'int';

    protected $fillable = [
        'user_id',
        'tache_id',
        'type',
        'canal',
        'message',
        'echeance',
        'date_envoi',
        'statut_envoi',
        'tentatives',
        'lue',
    ];

    protected $casts = [
        'echeance' => 'datetime',
        'date_envoi' => 'datetime',
        'tentatives' => 'integer',
        'lue' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tache(): BelongsTo
    {
        return $this->belongsTo(Tache::class);
    }
}
