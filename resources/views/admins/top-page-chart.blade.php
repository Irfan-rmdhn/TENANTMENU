<?php

use Livewire\Component;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

new class extends Component
{
    public array $datas = [];
    public string $lastReportAt = '';

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $result = Cache::remember('top-page', 300, function () {
            return Analytics::fetchMostVisitedPages(Period::days(7));
        });

        $this->datas = collect($result)
            ->map(fn ($data) => [
                'label'   => (string) $data['pageTitle'],
                'revenue' => (int) $data['screenPageViews'],
                'url' => (string) $data['fullPageUrl']
            ])
            ->values()
            ->toArray();

        $this->lastReportAt = Carbon::now()
            ->timezone('Asia/Jakarta')
            ->translatedFormat('d M Y, H:i') . ' WIB';
    }
};
?>

<aside class="border-8 border-stone-100 dark:border-stone-900 rounded-xl">
@placeholder
    <div class="p-4 bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-xl">
        <div class="flex justify-between items-center mb-6">
            <flux:skeleton class="h-6 w-48" />
            <flux:skeleton class="h-6 w-24" />
        </div>

        <div class="flex items-end gap-4 h-48 w-full px-2">
            <flux:skeleton class="flex-1 h-[40%] rounded-t-md" animate="shimmer" />
            <flux:skeleton class="flex-1 h-[70%] rounded-t-md" animate="shimmer" />
            <flux:skeleton class="flex-1 h-[50%] rounded-t-md" animate="shimmer" />
            <flux:skeleton class="flex-1 h-[90%] rounded-t-md" animate="shimmer" />
            <flux:skeleton class="flex-1 h-[60%] rounded-t-md" animate="shimmer" />
            <flux:skeleton class="flex-1 h-[80%] rounded-t-md" animate="shimmer" />
        </div>

        <div class="flex gap-4 mt-4">
            <flux:skeleton class="flex-1 h-3" />
            <flux:skeleton class="flex-1 h-3" />
            <flux:skeleton class="flex-1 h-3" />
            <flux:skeleton class="flex-1 h-3" />
            <flux:skeleton class="flex-1 h-3" />
            <flux:skeleton class="flex-1 h-3" />
        </div>
    </div>
@endplaceholder

<div class="h-full w-full bg-white dark:bg-stone-900 p-6 rounded-xl border border-stone-200 dark:border-stone-800" wire:poll.600s="loadData">
    <flux:heading size="lg" class="mb-4">Halaman Terpopuler Di Minggu Ini</flux:heading>

    <flux:chart :value="$datas">
        <flux:chart.viewport class="aspect-video">
            <flux:chart.svg>
                <flux:chart.bar field="revenue" class="fill-blue-600 dark:fill-blue-500" radius="4 4 0 0" />

                {{-- <flux:chart.axis axis="x" field="label" position="bottom">
                    <flux:chart.axis.tick class="text-[10px] text-zinc-400" />
                    <flux:chart.axis.line class="stroke-zinc-200" />
                </flux:chart.axis> --}}

                <flux:chart.axis axis="y" position="left">
                    <flux:chart.axis.grid class="stroke-zinc-100 dark:stroke-zinc-800" />
                    <flux:chart.axis.tick class="text-[10px] text-zinc-400" />
                </flux:chart.axis>
            </flux:chart.svg>

            <flux:chart.tooltip>
                <flux:chart.tooltip.heading field="label" />
                <flux:chart.tooltip.value field="revenue" label="Kunjungan" />
                <flux:chart.tooltip.value field="url" label="Url" />
            </flux:chart.tooltip>
        </flux:chart.viewport>
    </flux:chart>
</div>
</aside>
