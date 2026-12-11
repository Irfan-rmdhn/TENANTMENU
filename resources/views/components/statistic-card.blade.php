@props([
    'title' => null,
    'icon' => 'chart-spline',
    'count' => 0,
    'datas' => [],
])

<flux:card class="overflow-hidden relative group flex flex-col justify-between {{ ($datas) ? 'min-h-20' : 'min-h-36' }}">

    <flux:icon :name="$icon" class="size-28 text-stone-200 dark:text-stone-400 absolute right-2 top-1/2 -translate-y-1/2" />

    <div class="flex flex-col absolute left-4 top-1/2 -translate-y-1/2 z-1">
        <flux:heading class="text-4xl! tabular-nums flex items-start">
            {{ $count }}
        </flux:heading>

        <flux:text>{{ $title }}</flux:text>
    </div>

    @if($datas)
    <flux:chart class="-mx-8 -mb-8 min-h-32 z-0" :value="$datas">
        <flux:chart.svg gutter="0">
            <flux:chart.line class="text-sky-200/80 group-hover:text-sky-200 dark:text-sky-400/80 dark:group-hover:text-sky-400" />
            <flux:chart.point class="text-sky-300/80 group-hover:text-sky-300 dark:text-sky-500/80 dark:group-hover:text-sky-500" />
            <flux:chart.area class="text-sky-100/80 group-hover:text-sky-100 dark:text-sky-400/30" />

            <flux:chart.cursor />
        </flux:chart.svg>
    </flux:chart>
    @endif
</flux:card>
