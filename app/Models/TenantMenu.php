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
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class TenantMenu extends Model implements HasMedia
{
    use Cachable;
    use HasFactory;
    use HasQrCodes;
    use HasSlug;
    use InteractsWithMedia;
    use Userstamps;

    protected $fillable = [
        'tenant_id',
        'name',
        'slug',
        'description',
        'media_type', // image | video
        'media_path',
        'qr_code_path',
        'price',
        'is_available',
        'category_id',
        'hit',
        'rating',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public $appends = ['today_hits'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('thumbnails')->singleFile();
        $this->addMediaCollection('video')->singleFile();
        $this->addMediaCollection('images');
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
            $image = ImageService::providePlaceholder($this->name.' '.$this->description, $this);
        }

        return $image;
    }

    public function getVideoAttribute()
    {
        return $this->getFirstMediaUrl('video');
    }

    public function getImagesAttribute()
    {
        return $this->getFirstMediaUrl('images');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    // public function medias()
    // {
    //     return $this->hasMany(TenantMenuMedia::class);
    // }

    public function promotions()
    {
        return $this->belongsToMany(Promotion::class, PromotionMenu::class);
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
