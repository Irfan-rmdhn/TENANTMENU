<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageHitDaily extends Model
{
    public $timestamps = false;

    protected $fillable = ['date', 'hit'];

    public function casts()
    {
        return [
            'date' => 'date',
        ];
    }

    public function hitable()
    {
        return $this->morphTo();
    }
}
