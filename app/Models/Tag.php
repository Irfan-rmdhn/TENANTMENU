<?php

namespace App\Models;

use App\Models\Concerns\HasQrCodes;
use App\Models\Concerns\HasSlug;
use GeneaLabs\LaravelModelCaching\Traits\Cachable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Mattiverse\Userstamps\Traits\Userstamps;

class Tag extends Model
{
    use Cachable;
    use HasFactory;
    use HasQrCodes;
    use HasSlug;
    use Userstamps;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'qr_code_path',
    ];

    protected static function booted(): void
    {
        static::deleted(function ($model) {
            $model->qrCodes()->delete();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function tenants(): MorphToMany
    {
        return $this->morphedByMany(Tenant::class, 'taggable');
    }

    public function menus(): MorphToMany
    {
        return $this->morphedByMany(TenantMenu::class, 'taggable');
    }

    public function promotions(): MorphToMany
    {
        return $this->morphedByMany(Promotion::class, 'taggable');
    }

    public function qrCodes()
    {
        return $this->morphMany(QrCode::class, 'qrable');
    }
}
