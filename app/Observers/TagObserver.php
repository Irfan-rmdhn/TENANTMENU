<?php

namespace App\Observers;

class TagObserver extends AbstractSlugQrObserver
{
    protected function route(object $model): string
    {
        return route('front.label.detail', $model->slug);
    }
}
