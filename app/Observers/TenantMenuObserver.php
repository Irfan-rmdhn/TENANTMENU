<?php

namespace App\Observers;

class TenantMenuObserver extends AbstractSlugQrObserver
{
    protected function route(object $model): string
    {
        return route('front.menu.detail', [$model->category->slug, $model->slug]);
    }
}
