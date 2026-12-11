<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            $model->slug = static::generateUniqueSlug($model);
        });

        static::updating(function ($model) {
            if ($model->isDirty(static::slugSourceColumn())) {
                $model->slug = static::generateUniqueSlug($model);
            }
        });
    }

    protected static function slugSourceColumn(): string
    {
        return 'name';
    }

    protected static function slugColumn(): string
    {
        return 'slug';
    }

    protected static function generateUniqueSlug($model): string
    {
        $base = Str::slug($model->{static::slugSourceColumn()});
        $slug = $base;
        $i = 1;

        while (
            static::where(static::slugColumn(), $slug)
                ->when($model->exists, fn ($q) => $q->whereKeyNot($model->getKey()))
                ->exists()
        ) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
