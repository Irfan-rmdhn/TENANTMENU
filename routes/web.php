<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use App\Services\QrCodeService;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::livewire('/', 'front::index')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', 'admins::dashboard')->name('dashboard');
    Route::get('/database/{module}', \App\Livewire\Master\Index::class)->name('master.index');

    Route::prefix('backoffice')->group(function () {
        Route::get('promotion', \App\Livewire\Promotion\Main::class)->name('promotion.index');
        Route::get('promotion/create', \App\Livewire\Promotion\Form::class)->name('promotion.form');
        Route::get('promotion/{promotion}/edit', \App\Livewire\Promotion\Form::class)->name('promotion.edit');
        Route::get('promotion/{promotion}/{tenant?}', \App\Livewire\Promotion\Detail::class)->name('promotion.detail');
        Route::get('menu-has-promotion', \App\Livewire\Promotion\Menu::class)->name('menu-has-promotion');

        Route::get('menu-gallery', \App\Livewire\MenuGallery::class)->name('menu-gallery');

        Route::prefix('tenant')->as('tenant.')->group(function () {
            Route::get('/', \App\Livewire\Tenant\Index::class)->name('index');
            Route::get('menu', \App\Livewire\Tenant\Menu::class)->name('menu');
            Route::get('/menu/create', \App\Livewire\Tenant\TenantMenuForm::class)->name('menu.create.global');
            Route::get('{tenant}/menu/create', \App\Livewire\Tenant\TenantMenuForm::class)->name('menu.create');
            Route::get('{tenant}/menu/{menu}/edit', \App\Livewire\Tenant\TenantMenuForm::class)->name('menu.edit');
            Route::get('{tenant}', \App\Livewire\Tenant\Detail::class)->name('detail');
        });

        Route::get('user', \App\Livewire\User\Index::class)->name('user.index');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('setting', 'settings/app');
    Route::prefix('settings')->group(function () {
        Route::redirect('/', 'settings/app');
        Route::get('app', \App\Livewire\Settings\App::class)->name('app.edit');
        Route::get('profile', Profile::class)->name('profile.edit');
        Route::get('password', Password::class)->name('user-password.edit');
        Route::get('appearance', Appearance::class)->name('appearance.edit');
    });

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

Route::get('test', function () {
    $qr = QrCodeService::generateQr(
        text: config('app.url').'/'.request()->path,
        size: 320
    );

    return response($qr)
        ->header('Content-Type', 'image/webp');
});

Route::as('front.')->group(function () {
    Route::livewire('tenant', 'front::tenant.tenant-list')->name('tenant.index');
    Route::livewire('tenant/{tenant}', 'front::tenant.tenant-detail')->name('tenant.detail');

    Route::livewire('category', 'front::category.category-list')->name('category.index');
    Route::livewire('menu', 'front::menu.menu-list')->name('menu.index');

    Route::livewire('{category}', 'front::category.category-detail')->name('category.detail');
    Route::livewire('{category}/{menu}', 'front::menu.menu-detail')->name('menu.detail');

    Route::prefix('label')->as('label.')->group(function () {
        Route::get('/', \App\Livewire\Front\TagList::class)->name('index');
        Route::get('{tag}', \App\Livewire\Front\TagDetail::class)->name('detail');
    });

});
