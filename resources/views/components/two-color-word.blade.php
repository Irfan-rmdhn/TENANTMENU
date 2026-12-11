@props([
    'text' => false,
    'color' => ['green', 'stone', 'orange'],
])

<div>
    @foreach(explode(' ', $text ?? $slot) as $i => $word)
        <span @class(["text-{$color[$i % count($color)]}-600 dark:text-{$color[$i % count($color)]}-400"])>{{ $word }}</span>
    @endforeach
</div>
