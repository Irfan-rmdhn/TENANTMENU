<?php

namespace App\Console\Commands;

use App\Actions\RegenerateQrAction;
use App\Jobs\RegenerateQrJob;
use App\Models\Category;
use App\Models\Promotion;
use App\Models\Tag;
use App\Models\Tenant;
use App\Models\TenantMenu;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class RegenerateQrCode extends Command
{
    protected $signature = 'qr:regenerate
        {model? : tenant|menu|promotion|tag|category}
        {--id= : Specific model ID}
        {--queue : Dispatch as job}';

    protected $description = 'Regenerate primary QR Code';

    public function handle(RegenerateQrAction $action): int
    {
        $model = $this->argument('model');

        $map = [
            'tenant' => Tenant::class,
            'menu' => TenantMenu::class,
            'promotion' => Promotion::class,
            'tag' => Tag::class,
            'category' => Category::class,
        ];

        if ($model && ! isset($map[$model])) {
            $this->error('Invalid model type.');

            return self::FAILURE;
        }

        $models = $model
            ? collect([$map[$model]])
            : collect($map);

        foreach ($models as $class) {
            $query = $class::query();

            if ($id = $this->option('id')) {
                $query->whereKey($id);
            }

            $query->chunkById(50, function ($items) use ($action) {
                foreach ($items as $item) {
                    if ($this->option('queue')) {
                        dispatch(new RegenerateQrJob($item));
                    } else {
                        $action->execute($item); // SYNC MODE
                    }
                }
            });
        }

        $this->info('QR regeneration completed.');

        Artisan::call('cache:clear');

        return self::SUCCESS;
    }

    protected function regenerate(object $model): void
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

    protected function routeName(object $model): string
    {
        return match (true) {
            $model instanceof Tenant => 'tenant.detail',
            $model instanceof TenantMenu => 'menu.detail',
            $model instanceof Promotion => 'promotion.detail',
            $model instanceof Tag => 'label.detail',
            $model instanceof Category => 'category.detail',
        };
    }
}
