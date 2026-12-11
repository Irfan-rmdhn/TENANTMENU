<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PageHit extends Model
{
    protected $fillable = [
        'ip_address',
        'user_agent',
        'referrer',
    ];

    public function hitable(): MorphTo
    {
        return $this->morphTo();
    }
}
