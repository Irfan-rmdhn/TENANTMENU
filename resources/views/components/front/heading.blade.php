@props([
    'backgrounds' => false,
    'logo' => false,
    'title' => null,
    'subtitle' => null,
])

@php
    if($backgrounds && !is_array($backgrounds)) {
        $backgrounds = [$backgrounds];
    }

    if(!$backgrounds) {
        $backgrounds = ['images/logo-ikn.png'];
    }

    $text = url()->current();

    $qr = \App\Services\QrCodeService::generateQr($text, size: 200);

    $qr = base64_encode($qr);
@endphp

<div class="h-[calc(50vh-1rem)] md:h-50 overflow-hidden relative rounded-3xl shadow-lg">
    @if($backgrounds)
    <div class="w-full h-50 flex rounded-3xl shadow-lg" wire:poll.visible.30s>
        @foreach($backgrounds as $background)
        <div class="w-full">
            <img src="{{ asset($background) }}" alt="{{ $title }}" class="w-full h-full object-cover bg-right">
        </div>
        @endforeach
    </div>
    @endif

    <div class="absolute inset-0 bg-stone-800/50 backdrop-blur-sm md:backdrop-blur-none md:bg-linear-to-r from-stone-800 to-stone-800/35 flex flex-col md:flex-row justify-center md:justify-start items-center gap-2 md:gap-4 rounded-3xl px-1 py-4 md:py-0">
        @if($logo)
            <img src="{{ $logo }}" alt="{{ $title }}" class="aspect-square h-[calc(100%-0.5rem)] bg-white rounded-3xl shadow border-2 border-white/50">
        @else
            <img src="data:image/png;base64,{{ $qr }}" alt="{{ $title }}" class="bg-white h-[calc(100%-0.5rem)] rounded-3xl shadow-lg">
        @endif

        <div class="w-full">
            @if($title || $subtitle)
            <flux:heading level="2" class="text-5xl! font-light font-aclonica text-center md:text-start text-stone-200">
                @if($title) {{ $title }} @endif
                <flux:subheading class="text-lg! font-serif text-stone-200">
                    @if($subtitle) {{ $subtitle }} @endif
                </flux:subheading>
            </flux:heading>
            @endif
            {{ $slot }}
        </div>
    </div>
</div>
