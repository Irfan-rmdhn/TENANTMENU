<?php
use Livewire\Component;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;
use Illuminate\Support\Facades\Cache;

new class extends Component {
    public $datas = [];

    public function loadData()
    {
        $this->datas = Cache::remember('top-browser-test', 300, function () {
            $raw = Analytics::fetchTopBrowsers(Period::days(7));

            return collect($raw)
                ->map(
                    fn($row) => [
                        'browser' => $row['browser'] ?? 'Unknown',
                        'views' => (int) ($row['screenPageViews'] ?? 0),
                    ],
                )
                ->sortByDesc('views')
                ->values()
                ->toArray();
        });
    }

    public function mount()
    {
        $this->loadData();

        // dd($this->datas);
    }
}; ?>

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

<div class="h-full w-full bg-white dark:bg-stone-900 p-4 rounded-xl border border-stone-200 dark:border-stone-800"
    wire:poll.600s="loadData" wire:key="widget-top-browser-{{ count($datas) }}">
    <div class="mb-4">
        <flux:heading size="lg">Top Browser</flux:heading>
        <flux:text>Berdasarkan Page Views (Minggu Ini)</flux:text>
    </div>

    @if (count($datas) > 1)
        <flux:chart wire:model="datas" >
            <flux:chart.viewport class="aspect-video">
                <flux:chart.svg>
                    <flux:chart.stack width="45%">
                        <flux:chart.bar field="views" class="fill-indigo-600" radius="4" />
                    </flux:chart.stack>

                    <flux:chart.axis axis="x" field="browser">
                        <flux:chart.axis.tick />
                        <flux:chart.axis.line />
                    </flux:chart.axis>

                    <flux:chart.axis axis="y">
                        <flux:chart.axis.grid />
                        <flux:chart.axis.tick />
                    </flux:chart.axis>
                </flux:chart.svg>

                <flux:chart.tooltip>
                    <flux:chart.tooltip.heading field="browser" />
                    <flux:chart.tooltip.value field="views" label="Page Views" />
                </flux:chart.tooltip>
            </flux:chart.viewport>
        </flux:chart>
    @else
        <div class="h-[200px] flex items-center justify-center border border-dashed rounded-xl border-stone-200">
            <flux:subheading>Belum ada data pengunjung...</flux:subheading>
        </div>
    @endif
</div>
</aside>
