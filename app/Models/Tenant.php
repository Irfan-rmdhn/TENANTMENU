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
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model implements HasMedia
{
    use Cachable;
    use HasFactory;
    use HasQrCodes;
    use HasSlug;
    use InteractsWithMedia;
    use Userstamps;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'photo',
        'whatsapp_number',
        'qr_code_path',
        'is_active',
        'category_id',
        'hit',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $with = ['qrCodes'];

    public $appends = ['thumbnail', 'primary_qr', 'latest_qr', 'today_hits'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getPrimaryQrAttribute()
    {
        return $this->qrCodes()
            ->where('is_primary', true)
            ->latest()
            ->first();
    }

    public function getLatestQrAttribute()
    {
        return $this->qrCodes()
            ->latest()
            ->first();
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
        $image = $this->photo;

        // if (! $image) {
        //     $image = $this->getFirstMediaUrl('thumbnails', 'thumbnails-resized');
        // }

        // if (! $image) {
        //     $image = ImageService::providePlaceholder($this->name.' '.$this->description, $this);
        // }

        return $image ?? asset('images/no_img.png');
    }

    public function getLogoAttribute()
    {
        $image = $this->photo;

        // if (! $image) {
        //     $image = $this->getFirstMediaUrl('thumbnails', 'thumbnails-resized');
        // }

        // if (! $image) {
        //     $image = ImageService::providePlaceholder($this->name.' '.$this->description, $this);
        // }

        return $image ?? asset('images/no_img.png');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function menus()
    {
        return $this->hasMany(TenantMenu::class);
    }

    public function promotions(): MorphToMany
    {
        return $this->morphToMany(Promotion::class, 'promoable', 'promotion_menu');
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
