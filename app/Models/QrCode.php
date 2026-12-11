<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class QrCode extends Model
{
    protected $fillable = [
        'qrable_type',
        'qrable_id',
        'payload',
        'path',
        'hash',
        'style',
        'eye',
        'size',
        'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (QrCode $qr) {
            if ($qr->is_primary) {
                static::where('qrable_type', $qr->qrable_type)
                    ->where('qrable_id', $qr->qrable_id)
                    ->where('id', '!=', $qr->id)
                    ->update(['is_primary' => false]);
            }
        });
    }

    public function qrable(): MorphTo
    {
        return $this->morphTo();
    }
}
