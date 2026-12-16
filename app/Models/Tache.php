<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tache extends Model
{
    public $timestamps = false;

    use HasFactory;

    protected $table = 'taches';

    protected $fillable = [
        'user_id',
        'nom',
        'description',
        'date',
        'heure',
        'statut',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public $incrementing = true;
    public $keyType = 'int';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }
}
