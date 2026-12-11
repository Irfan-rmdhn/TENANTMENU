<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class AppSettingService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    protected string $cacheKey = 'app.settings';

    public function all(): array
    {
        return Cache::rememberForever($this->cacheKey, function () {
            return Setting::pluck('setting_value', 'setting_key')->toArray();
        });
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $key = str_starts_with($key, 'app_') ? $key : "app_{$key}";

        return $this->all()[$key] ?? $default;
    }

    public function clearCache(): void
    {
        Cache::forget($this->cacheKey);
    }
}
