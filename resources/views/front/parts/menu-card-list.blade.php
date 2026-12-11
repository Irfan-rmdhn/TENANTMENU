<?php

use Livewire\Component;
use App\Models\TenantMenu;

new class extends Component
{
    public TenantMenu $menu;

    public $waText;

    public function mount(TenantMenu $menu)
    {
        $this->menu = $menu;
        $this->waText = "Halo {$menu->tenant->name}, saya ingin memesan menu {$menu->name}";
    }
};
?>

<flux:card class="p-0! flex flex-col md:flex-row overflow-hidden">
    @php
        $video = $menu->video;
        $mediaItems = $menu->getMedia('images');
        $image = $menu->thumbnail;
    @endphp

    <div class="w-full md:w-1/5 aspect-4/3 flex items-center justify-center">
        <x-carousel aspect="aspect-square" duration="5000">
            <x-carousel.item>
                <img src="data:image/png;base64,{{ base64_encode(generate_qr($waText)) }}" alt="{{ $menu->name }}" class="w-full h-full object-contain transform group-hover:scale-105 transition-transform duration-500">
            </x-carousel.item>

            @if($video)
                <x-carousel.item>
                    <video src="{{ $video }}" autoplay muted loop class="w-full h-full object-cover"></video>
                </x-carousel.item>
            @elseif($mediaItems->count())
                @foreach ($mediaItems as $media)
                    <x-carousel.item>
                        <img src="{{ $media->getUrl() }}" alt="{{ $menu->name }}" class="w-full h-full object-contain transform group-hover:scale-105 transition-transform duration-500">
                    </x-carousel.item>
                @endforeach
            @elseif($image)
                <x-carousel.item>
                    <img src="{{ $image }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                </x-carousel.item>
            @elseif(!$video && !$image)
                <x-carousel.item>
                    <img src="{{ asset('images/no_img.png') }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                </x-carousel.item>
            @endif
        </x-carousel>
    </div>

    {{-- <div class="w-full md:w-1/5 aspect-4/3 flex items-center justify-center">
        <img src="data:image/png;base64,{{ base64_encode(generate_qr($waText)) }}" alt="{{ $menu->name }}" class="w-full h-full object-contain transform group-hover:scale-105 transition-transform duration-500">
    </div> --}}

    <div class="w-full md:w-4/5 p-6 space-y-2 flex flex-col justify-between">
        <flux:heading level="4" class="text-3xl! font-semibold flex flex-col md:flex-row justify-between items-start gap-2">
            <div class="flex-1 shrink-0">
                <span class="font-aclonica tracking-wider">
                    {{ $menu->name }}
                </span>

                <div class="flex items-center gap-2">
                    <a href="{{ route('front.category.detail', $menu->category->slug) }}">
                        <flux:badge icon="tag" icon:variant="outline" color="green" rounded>
                            {{ $menu->category->name }}
                        </flux:badge>
                    </a>

                    <a href="{{ route('front.tenant.detail', $menu->tenant->slug) }}">
                        <flux:badge icon="store" icon:variant="outline" color="blue" rounded>
                            {{ $menu->tenant->name }}
                        </flux:badge>
                    </a>
                </div>
            </div>

            <flux:button.group class="hidden md:flex">
                <flux:button size="sm" icon="eye" icon:variant="outline">
                    {{ $menu->hit }}
                </flux:button>

                {{-- <flux:button size="sm" icon="star" icon:variant="outline">
                    {{ $menu->rating }}
                </flux:button> --}}
            </flux:button.group>
        </flux:heading>


        <p class="text-lg">{{ $menu->description }}</p>

        <div class="text-2xl font-semibold">{{ ribuan($menu->price) }}</div>

        <x-order-button :tenant="$menu->tenant" :$menu />

    </div>

</flux:card>
