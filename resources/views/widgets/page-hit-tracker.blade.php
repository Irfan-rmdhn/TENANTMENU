<?php

use App\Jobs\RecordPageHitJob;
use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

new class extends Component
{
    public Model $model;

    public function mount(Model $model): void
    {
        RecordPageHitJob::dispatch(
            get_class($model),
            $model->getKey(),
            [
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'referrer' => request()->header('referer'),
            ]
        );
    }
};
?>

<flux:tooltip content="Pengunjung hari ini">
    <div>
        <flux:button size="sm" icon="eye" icon:variant="outline" class="rounded-full!" wire:poll.5seconds disabled>
            {{ $model->today_hits }}
        </flux:button>
    </div>
</flux:tooltip>
