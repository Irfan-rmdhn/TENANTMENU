<?php

namespace App\Observers;

abstract class AbstractSlugQrObserver
{
    abstract protected function route(object $model): string;

    public function created(object $model): void
    {
        $this->generate($model);
    }

    public function updated(object $model): void
    {
        if ($model->wasChanged('slug')) {
            $this->generate($model);
        }
    }

    protected function generate(object $model): void
    {
        $qr = $model->generateQr(
            $this->route($model),
            primary: true
        );

        $model->setPrimaryQr($qr);
    }
}
