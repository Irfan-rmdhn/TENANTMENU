@props([
    'class' => null,
    'title' => null,
])

@php
    $segments = request()->segments();
    $segmentCount = count($segments);

    $buildUrl = function($i) use ($segments) {
        return url(implode('/', array_slice($segments, 0, $i + 1)));
    };
@endphp

<flux:breadcrumbs class="h-full my-auto print:hidden {{ $class }}">
    {{-- Home --}}
    <flux:breadcrumbs.item href="{{ route('dashboard') }}">
        <flux:tooltip :content="__('Dashboard')" position="bottom">
            <flux:icon.home-modern class="size-5 stroke-1" />
        </flux:tooltip>
    </flux:breadcrumbs.item>

    {{-- Jika hanya 1 atau 2 segmen, tampilkan semuanya --}}
    @if ($segmentCount <= 3)
        @foreach ($segments as $i => $seg)
            @if ($i == $segmentCount - 1)
                <flux:breadcrumbs.item class="text-xs">
                    {{ $title }}
                </flux:breadcrumbs.item>
            @else
                <flux:breadcrumbs.item class="text-xs" href="{{ $buildUrl($i) }}">
                    {{ ucwords(str_replace('-', ' ', $seg)) }}
                </flux:breadcrumbs.item>
            @endif
        @endforeach

    {{-- Jika lebih dari 2 segmen --}}
    @else
        {{-- Segment pertama --}}
        <flux:breadcrumbs.item class="text-xs" href="{{ $buildUrl(0) }}">
            {{ ucwords(str_replace('-', ' ', $segments[0])) }}
        </flux:breadcrumbs.item>

        {{-- Dropdown untuk segmen tengah --}}
        <flux:breadcrumbs.item class="text-xs">
            <flux:dropdown hover position="bottom">
                <flux:button icon="ellipsis-horizontal" variant="ghost" size="sm" />
                <flux:navmenu>
                    @foreach(range(1, $segmentCount - 2) as $i)
                    {{-- @for ($i = 1; $i < $segmentCount - 1; $i++) --}}
                        <flux:navmenu.item href="{{ $buildUrl($i) }}">
                            {{ ucwords(str_replace('-', ' ', $segments[$i])) }}
                        </flux:navmenu.item>

                        @if(!$loop->last)
                            <flux:separator variant="subtle" />
                        @endif
                    @endforeach
                </flux:navmenu>
            </flux:dropdown>
        </flux:breadcrumbs.item>

        {{-- Segment terakhir pakai pageTitle --}}
        <flux:breadcrumbs.item class="text-xs">
            {{ $title }}
        </flux:breadcrumbs.item>
    @endif
</flux:breadcrumbs>
