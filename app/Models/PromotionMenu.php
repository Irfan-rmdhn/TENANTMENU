<?php

namespace App\Models;

use GeneaLabs\LaravelModelCaching\Traits\Cachable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class PromotionMenu extends Pivot
{
    use Cachable;
    use HasFactory;

    protected $table = 'promotion_menu';

    protected $fillable = [
        'promotion_id',
        'promoable_type',
        'promoable_id',
    ];

    public function promoable()
    {
        return $this->morphTo();
    }

    public function getTenantAttribute()
    {
        return $this->tenantMenu?->tenant;
    }
}
