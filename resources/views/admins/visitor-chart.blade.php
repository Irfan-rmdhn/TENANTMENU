<?php

use Livewire\Component;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Session;

new class extends Component
{
    public array $datas = [];

    // public $length {
    //     get => cache()->get(auth()->id() . '-visitor-chart', 14);
    //     set => cache()->put(auth()->id() . '-visitor-chart', (int) $value);
    // }

    #[Session]
    public $length = 14;

    public function mount()
    {
        $this->loadData();
    }

    public function updatedLength($value)
    {
        // cache()->forget('ga_full_stats_' . (int) $value);

        $this->loadData();
    }

    public function loadData()
    {
        $days = (int) $this->length;
        $cacheKey = 'ga_full_stats_' . $days;

        $this->datas = Cache::remember($cacheKey, 300, function () use ($days) {

            $current = Analytics::fetchTotalVisitorsAndPageViews(
                Period::days($days)
            );

            $currentRaw = collect($current)->keyBy(
                fn ($item) => $item['date']->toDateString()
            );

            $past = Analytics::fetchTotalVisitorsAndPageViews(
                Period::create(
                    now()->subMonth()->subDays($days - 1),
                    now()->subMonth()
                )
            );

            $pastRaw = collect($past)->keyBy(
                fn ($item) => $item['date']->toDateString()
            );

            $dates = collect();
            for ($i = $days - 1; $i >= 0; $i--) {
                $dates->push(now()->subDays($i)->toDateString());
            }

            return $dates->map(function ($date) use ($currentRaw, $pastRaw) {

                $yesterdayDate = \Carbon\Carbon::parse($date)->subDay()->toDateString();
                $pastMonthDate = \Carbon\Carbon::parse($date)->subMonth()->toDateString();

                return [
                    'date' => $date,
                    'hit' => (int) (
                        $currentRaw[$date]['activeUsers'] ?? 0
                    ),
                    'yesterday_date' => $yesterdayDate,
                    'yesterday_hit' => (int) (
                        $currentRaw[$yesterdayDate]['activeUsers'] ?? 0
                    ),
                    'past_month_date' => $pastMonthDate,
                    'past_month_hit' => (int) (
                        $pastRaw[$pastMonthDate]['activeUsers'] ?? 0
                    ),
                ];
            })->values()->toArray();
        });
    }

    public function render()
    {
        return $this->view();
    }
};

?>

@placeholder
    <flux:skeleton.group animate="shimmer" class="bg-white h-[395px] p-4">
        <div class="flex justify-between gap-12">

            <div class="flex items-start gap-4">
                <div class="flex flex-col">
                    <flux:text class="tabular-nums">Pengunjung</flux:text>

                    <flux:heading size="xl" class="tabular-nums">
                        <flux:skeleton.line class="h-6 w-20" />
                    </flux:heading>

                    <flux:text class="tabular-nums">
                        <flux:skeleton.line class="h-6 w-20" />
                    </flux:text>
                </div>

                <div class="flex flex-col">
                    <flux:text class="tabular-nums">Bulan Lalu</flux:text>

                    <flux:heading size="lg" class="tabular-nums">
                        <flux:skeleton.line class="h-6 w-20" />
                    </flux:heading>
                </div>
            </div>

            <flux:heading size="lg">
                Statistik Pengunjung
                <flux:subheading>Data kunjungan harian<br />(30 hari terakhir)</flux:subheading>
            </flux:heading>
        </div>
        <flux:skeleton class="h-[80%]" />
    </flux:skeleton.group>
@endplaceholder

<flux:card class="p-0!">
    <flux:chart wire:model="datas" wire:key="visitor-chart-{{ $length }}" class="grid gap-6" wire:poll.600s>
        <div class="w-full flex flex-col md:flex-row justify-between items-center gap-1 px-4 pt-4">
            <flux:heading size="xl">
                Statistik Pengunjung
                <flux:subheading>Data kunjungan harian ({{ $length }} hari terakhir)</flux:subheading>
            </flux:heading>

            <flux:radio.group wire:model.live="length" variant="segmented" label="Periode" scrollable>
                @foreach([14,30,60,90,120] as $l)
                    <flux:radio :value="$l" label="{{ $l }}" />
                @endforeach
            </flux:radio.group>
        </div>

        <flux:chart.summary class="flex justify-between px-4">
            <div class="shrink-0 flex items-start gap-4">
                <div class="flex flex-col">
                    <div class="flex justify-start items-end gap-4">
                        <div class="flex flex-col items-end">
                            <flux:heading size="xl" class="tabular-nums">
                                <flux:chart.summary.value field="hit" :format="['notation' => 'compact']" />
                            </flux:heading>

                            <flux:text class="tabular-nums">
                                <flux:chart.summary.value field="date" :format="['year' => 'numeric', 'month' => 'short', 'day' => 'numeric']" />
                            </flux:text>
                        </div>

                        <div class="flex flex-col items-end">
                            <flux:heading size="lg" class="text-lg! tabular-nums">
                                <flux:chart.summary.value field="yesterday_hit" :format="['notation' => 'compact']" />
                            </flux:heading>

                            <flux:text class="tabular-nums">
                                <flux:chart.summary.value field="yesterday_date" :format="['year' => 'numeric', 'month' => 'short', 'day' => 'numeric']" />
                            </flux:text>
                        </div>

                        <div class="flex flex-col items-end">
                            <flux:heading class="tabular-nums">
                                <flux:chart.summary.value field="past_month_hit" :format="['notation' => 'compact']" />
                            </flux:heading>

                            <flux:text class="tabular-nums">
                                <flux:chart.summary.value field="past_month_date" :format="['year' => 'numeric', 'month' => 'short', 'day' => 'numeric']" />
                            </flux:text>
                        </div>
                    </div>
                </div>

            </div>
        </flux:chart.summary>

        <flux:chart.viewport class="aspect-[3/0.6]">
            <flux:chart.svg>
                <flux:chart.line field="past_month_hit" class="text-blue-300 dark:text-white/40" stroke-dasharray="2 2" />
                <flux:chart.area field="past_month_hit" class="text-blue-200/80 dark:text-white/40" />

                {{-- <flux:chart.line field="yesterday_hit" class="text-gray-200 dark:text-white/40" stroke-dasharray="4 4" />
                <flux:chart.area field="yesterday_hit" class="text-gray-100/50 dark:text-white/40" /> --}}


                <flux:chart.line field="hit" class="text-sky-500 dark:text-sky-400" />
                <flux:chart.point field="hit" class="text-sky-300/80 hover:text-sky-300 dark:text-sky-500/80 dark:hover:text-sky-500" />
                <flux:chart.area field="hit" class="text-sky-200/50 hover:text-sky-100 dark:text-sky-400/30" />


                <flux:chart.axis axis="x" field="date" :format="['year' => 'numeric', 'month' => 'short', 'day' => 'numeric']">
                    <flux:chart.axis.tick />
                    <flux:chart.axis.line />
                </flux:chart.axis>

                <flux:chart.axis axis="y" field="hit">
                    <flux:chart.axis.grid />
                    <flux:chart.axis.tick />
                </flux:chart.axis>

                <flux:chart.cursor />
            </flux:chart.svg>

            <flux:chart.tooltip>
                <flux:chart.tooltip.heading field="date" />
                <flux:chart.tooltip.value field="hit" label="Hari ini" />
                <flux:chart.tooltip.value field="yesterday_hit" label="Kemarin" />
                <flux:chart.tooltip.value field="past_month_hit" label="Bulan Lalu" />
            </flux:chart.tooltip>
        </flux:chart.viewport>
    </flux:chart>
    <flux:text class="text-end pb-2 pr-2">*diperbarui setiap 10 menit</flux:text>
</flux:card>
