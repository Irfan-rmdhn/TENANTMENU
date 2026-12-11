<?php

use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Session;
use Livewire\Attributes\Renderless;
use Livewire\Attributes\Async;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public $metricSort = [];

    public function mount()
    {
        $this->metricSort = cache()->get('metric-sort', $this->metricSort);

        if (!$this->metricSort) {
            cache()->put('metric-sort', ['tenant-metric', 'tenant-menu-metric', 'category-metric', 'promotion-metric', 'today-visitor-metric', 'this-month-metric']);
        }
    }

    public function render()
    {
        $this->metricSort = cache()->get('metric-sort');

        return $this->view([
            'title' => 'Dashboard',
            'description' => 'Selamat datang di ' . config('app.name') . ' dashboard.',
        ]);
    }

    // #[Renderless, Async]
    // public function metricSortHandler($item, $position)
    // {
    //     $this->metricSort = array_diff($this->metricSort, [$item]);
    //     $this->metricSort = array_values($this->metricSort);
    //     array_splice($this->metricSort, $position, 0, $item);

    //     cache(['metric-sort' => $this->metricSort]);
    // }
};
?>

<x-slot:title>{{ $title }}</x-slot:title>
<x-slot:description>{{ $description }}</x-slot:description>

<section class="space-y-6">
    <flux:heading level="1" size="xl"
        class="flex flex-col md:flex-row justify-between gap-3 sticky top-0 z-10 bg-white/75 backdrop-blur-sm rounded-t-lg">
        <div class="shrink-0 flex items-center gap-3">
            <flux:icon name="layout-panel-left" class="size-12 stroke-1" />

            <div>
                {{ $title }}
                <flux:subheading>{{ $description }}</flux:subheading>
            </div>
        </div>

        {{-- <div class="flex justify-between md:justify-end w-full items-center gap-3">
            <flux:button icon="arrow-path" wire:click="$refresh" wire:island="metric"></flux:button>
        </div> --}}
    </flux:heading>

    <div class="bg-stone-100 p-2 rounded-xl mx-2">
        @island(name: 'visitor-chart', lazy: true, defer: true)
            <livewire:admins::visitor-chart />
        @endisland
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 2xl:grid-cols-3 gap-4">
        <div>
            @island(name: 'top-page-chart', lazy: true, defer: true)
                <livewire:admins::top-page-chart />
            @endisland
        </div>
        <div>
            @island(name: 'top-browser', lazy: true, defer: true)
            <livewire:admins::top-browser />
            @endisland
        </div>
        <div>
            @island(name: 'user-type-chart', lazy: true)
                <livewire:admins::user-type-chart />
            @endisland
        </div>
    </div>

    <div class="flex flex-col 2xl:flex-row gap-4">
        <div class="2xl:basis-1/4">
            @island(name: 'city-list', lazy: true, defer: true)
                <livewire:admins::city-list />
            @endisland
        </div>

        <div class="2xl:basis-3/4">
            @island(name: 'metric', lazy: true, defer: true)
                <div
                    class="min-h-[308px] flex justify-around items-center flex-wrap w-full [&>div]:basis-[48%] lg:[&>div]:basis-[32%] gap-y-4">
                    @placeholder
                        @foreach (range(1, 6) as $i)
                            <flux:card class="relative">
                                <flux:skeleton.group animate="shimmer" class="h-32 flex flex-col justify-center">
                                    <div>
                                        <flux:skeleton.line class="h-12 w-1/4" />
                                        <flux:skeleton.line class="w-1/2" />
                                    </div>

                                    <flux:icon name="chart-spline"
                                        class="size-28 text-stone-200 dark:text-stone-400 absolute right-2 top-1/2 -translate-y-1/2" />
                                </flux:skeleton.group>
                            </flux:card>
                        @endforeach
                    @endplaceholder

                    @foreach ($this->metricSort as $item)
                        <div wire:key="{{ $item }}">
                            @if ($item == 'tenant-metric')
                                <livewire:widgets::model-statistic model="tenant" title="Tenant" />
                            @elseif($item == 'tenant-menu-metric')
                                <livewire:widgets::model-statistic model="tenant-menu" title="Menu" />
                            @elseif($item == 'category-metric')
                                <livewire:widgets::model-statistic model="category" title="Kategori" />
                            @elseif($item == 'promotion-metric')
                                <livewire:widgets::model-statistic model="promotion" title="Promosi" />
                            @elseif($item == 'today-visitor-metric')
                                <livewire:widgets::today-visitor-count />
                            @elseif($item == 'this-month-metric')
                                <livewire:widgets::this-month-visitor />
                            @endif
                        </div>
                    @endforeach
                </div>
            @endisland
        </div>
    </div>

</section>
