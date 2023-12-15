<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Audit extends Model
{
    // The attributes that are mass assignable.
    protected $fillable = [
        'user_id',
        'event',
        'auditable_id',
        'auditable_type',
        'old_values',
        'new_values',
        'url',
        'ip_address',
        'user_agent',
        'tags',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];


    // Get the auditable model that is associated with the audit.
    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    // Get the user that is associated with the audit.
    public function user(): BelongsTo
    {
        return $this->belongsTo('App\Models\User');
    }
}
