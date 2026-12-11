<?php

namespace App\Observers;

class TenantObserver extends AbstractSlugQrObserver
{
    protected function route(object $model): string
    {
        return route('front.tenant.detail', $model->slug);
    }
}
