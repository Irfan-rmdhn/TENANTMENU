<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Promotion;
use App\Models\Tag;
use App\Models\Tenant;
use App\Models\TenantMenu;
use App\Models\User;
use App\Observers\PromotionObserver;
use App\Observers\TagObserver;
use App\Observers\TenantMenuObserver;
use App\Observers\TenantObserver;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        foreach (glob(app_path().'/Helpers/*.php') as $file) {
            require_once $file;
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Tenant::observe(TenantObserver::class);
        TenantMenu::observe(TenantMenuObserver::class);
        // Promotion::observe(PromotionObserver::class);
        Tag::observe(TagObserver::class);

        Gate::before(function (User $user, $ability) {
            return $user->hasRole(['superadmin', 'admin']) ? true : null;
        });

        Relation::morphMap([
            'tenant' => Tenant::class,
            'menu' => TenantMenu::class,
            'promotion' => Promotion::class,
            'category' => Category::class,
            'promo_toko' => Tenant::class,
        ]);
    }
}
