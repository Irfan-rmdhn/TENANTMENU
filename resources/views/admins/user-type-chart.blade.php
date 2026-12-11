<?php

use Livewire\Component;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;
use Illuminate\Support\Facades\Cache;

new class extends Component {
    public array $datas = [];

    public function loadData()
    {
        $this->datas = Cache::remember('user-type-stats', 300, function () {
            $raw = Analytics::get(Period::days(7), ['activeUsers'], ['newVsReturning', 'date']);

            return collect($raw)
                ->groupBy(function ($item) {
                    return $item['date']->format('d M Y');
                })
                ->map(function ($dayItems, $label) {
                    return [
                        'label' => $label,
                        'baru' => (int) ($dayItems->where('newVsReturning', 'new')->first()['activeUsers'] ?? 0),
                        'lama' => (int) ($dayItems->where('newVsReturning', 'returning')->first()['activeUsers'] ?? 0),
                    ];
                })
                ->values()
                ->toArray();
        });
    }

    public function mount()
    {
        $this->loadData();

        // dd($this->datas);
    }
};

?>

<aside class="border-8 border-stone-100 dark:border-stone-900 rounded-xl">
@placeholder
    <flux:card class="h-80 flex items-center justify-center">
        <flux:skeleton variant="circle" class="size-40" />
    </flux:card>
@endplaceholder

<div class="w-full bg-white dark:bg-stone-900 p-4 rounded-xl border border-stone-200 dark:border-stone-800" wire:poll.600s="loadData">
    <div class="flex flex-col md:flex-row justify-between gap-4 mb-4">
        <div>
            <flux:heading size="lg">Tipe Pengunjung</flux:heading>
            <flux:text>Minggu Ini</flux:text>
        </div>
        <div class="flex justify-center gap-4 pt-4 border-t border-stone-100 dark:border-stone-800">
            <div class="flex items-center gap-2">
                <div class="size-3 rounded-sm bg-indigo-500"></div>
                <flux:text size="sm">Baru</flux:text>
            </div>
            <div class="flex items-center gap-2">
                <div class="size-3 rounded-sm bg-rose-500"></div>
                <flux:text size="sm">Lama</flux:text>
            </div>
        </div>
    </div>

    <flux:chart wire:model="datas">
        <flux:chart.viewport class="aspect-video">
            <flux:chart.svg>
                <flux:chart.group>
                    <flux:chart.bar field="baru" class="fill-indigo-500" radius="4" />
                    <flux:chart.bar field="lama" class="fill-rose-500" radius="4" />
                </flux:chart.group>

                <flux:chart.axis axis="x" field="label">
                    <flux:chart.axis.tick />
                </flux:chart.axis>

                <flux:chart.axis axis="y">
                    <flux:chart.axis.grid />
                </flux:chart.axis>
            </flux:chart.svg>

            <flux:chart.tooltip>
                <flux:chart.tooltip.heading field="label" />
                <flux:chart.tooltip.value field="baru" label="Baru" />
                <flux:chart.tooltip.value field="lama" label="Lama" />
            </flux:chart.tooltip>
        </flux:chart.viewport>
    </flux:chart>
</div>
</aside>
