@props([
    'icon' => 'utensils-crossed',
    'text' => 'Data tidak tersedia',
])
<div {{ $attributes->merge(['class' => 'w-full mt-8']) }}>
    <flux:icon :name="$icon" icon:variant="outline" @class(['stroke-1', 'w-24', 'h-24', 'mx-auto', 'animate-bounce']) />
    <p @class(['text-lg', 'text-center'])>{{ $text }}</p>
</div>
