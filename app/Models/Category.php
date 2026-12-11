<?php

namespace App\Models;

use App\Models\Concerns\HasQrCodes;
use App\Models\Concerns\HasSlug;
use App\Services\ImageService;
use GeneaLabs\LaravelModelCaching\Traits\Cachable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Mattiverse\Userstamps\Traits\Userstamps;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Category extends Model implements HasMedia
{
    use Cachable;
    use HasFactory;
    use HasQrCodes;
    use HasSlug;
    use InteractsWithMedia;
    use Userstamps;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'media_type', // image | video
        'media_path',
        'module', // tenant | menu
        'is_active',
        'hit',
    ];

    public $appends = ['today_hits'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('thumbnails')
            ->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumbnails-resized')
            ->fit(Fit::Contain, 300, 300)
            ->nonQueued();
    }

    public function getThumbnailAttribute()
    {
        $image = $this->getFirstMediaUrl('thumbnails');

        if (! $image) {
            // $image = ImageService::providePlaceholder($this->name.' '.$this->description, $this);
            $image = asset(ImageService::DEFAULT_IMAGE);
        }

        return $image;
    }

    public function tenants()
    {
        return $this->hasMany(Tenant::class);
    }

    public function menus()
    {
        return $this->hasMany(TenantMenu::class);
    }

    public function promotions()
    {
        return $this->hasMany(Promotion::class);
    }

    public function qrCodes()
    {
        return $this->morphMany(QrCode::class, 'qrable');
    }

    public function hits(): MorphMany
    {
        return $this->morphMany(PageHit::class, 'hitable');
    }

    public function dailyHits(): MorphMany
    {
        return $this->morphMany(PageHitDaily::class, 'hitable');
    }

    public function getTodayHitsAttribute(): int
    {
        return $this->dailyHits()
            ->where('date', now()->format('Y-m-d'))
            ->sum('hit') ?? 0;
    }
}
