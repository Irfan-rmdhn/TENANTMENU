<?php

namespace App\Providers;

use App\Services\AppSettingService;
use Illuminate\Support\ServiceProvider;

class AppSettingProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(AppSettingService::class, function () {
            return new AppSettingService;
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
