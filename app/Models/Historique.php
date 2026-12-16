<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Historique extends Model
{
    public $timestamps = false;

    use HasFactory;

    protected $table = 'historique';

    public $incrementing = true;
    public $keyType = 'int';

    protected $fillable = [
        'user_id',
        'action',
        'tache_nom',
        'details',
        'date_action',
    ];

    protected $casts = [
        'date_action' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
