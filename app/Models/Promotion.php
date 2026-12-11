<?php

namespace App\Models;

use App\Models\Concerns\HasQrCodes;
use App\Models\Concerns\HasSlug;
use App\Services\ImageService;
use GeneaLabs\LaravelModelCaching\Traits\Cachable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Mattiverse\Userstamps\Traits\Userstamps;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Promotion extends Model implements HasMedia
{
    use Cachable;
    use HasFactory;
    use HasQrCodes;
    use HasSlug;
    use InteractsWithMedia;
    use Userstamps;

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'description',
        'image',
        'hit',
        'qr_code_path',
        'start_date',
        'end_date',
        'is_active',
        'promo_type',
        'value',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
    ];

    protected static function slugSourceColumn(): string
    {
        return 'title';
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->singleFile();
    }

    public function getImageAttribute()
    {
        $image = $this->getFirstMediaUrl('image');

        if (! $image) {
            $image = ImageService::providePlaceholder($this->title, $this, 'image');
        }

        return $image;
    }

    public function tenants(): MorphToMany
    {
        return $this->morphedByMany(Tenant::class, 'promoable', 'promotion_menu');
    }

    public function categories(): MorphToMany
    {
        return $this->morphedByMany(Category::class, 'promoable', 'promotion_menu');
    }

    public function menus(): MorphToMany
    {
        return $this->morphedByMany(TenantMenu::class, 'promoable', 'promotion_menu');
    }

    public function promotionMenus()
    {
        return $this->hasMany(\App\Models\PromotionMenu::class);
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function qrCodes()
    {
        return $this->morphMany(QrCode::class, 'qrable');
    }

    public function hits(): MorphMany
    {
        return $this->morphMany(PageHit::class, 'hitable');
    }

    public function dailyHits()
    {
        return $this->morphMany(PageHitDaily::class, 'hitable');
    }
}
