<?php

namespace App\Actions;

use App\Models\Category;
use App\Models\Promotion;
use App\Models\Tag;
use App\Models\Tenant;
use App\Models\TenantMenu;
use Illuminate\Database\Eloquent\Model;

class RegenerateQrAction
{
    public function execute(Model $model): void
    {
        if (! method_exists($model, 'generateQr')) {
            return;
        }

        $qr = $model->generateQr(
            route($this->routeName($model), $model->slug),
            primary: true
        );

        $model->setPrimaryQr($qr);
    }

    protected function routeName(Model $model): string
    {
        return match (true) {
            $model instanceof Tenant => 'front.tenant.detail',
            $model instanceof TenantMenu => 'front.menu.detail',
            $model instanceof Promotion => 'front.promotion.detail',
            $model instanceof Tag => 'front.label.detail',
            $model instanceof Category => 'front.category.detail',
        };
    }
}
