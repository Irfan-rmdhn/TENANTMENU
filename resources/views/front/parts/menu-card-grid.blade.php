<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Services\QrCodeService;
use App\Models\TenantMenu;

new class extends Component
{
    public TenantMenu $menu;

    public $variant = 'default';

    public $text;

    public function mount(TenantMenu $menu)
    {
        $this->menu = $menu;
    }

    #[Computed]
    public function qrCode()
    {
        $text = "Halo {$this->menu->tenant->name}, saya ingin memesan menu {$this->menu->name}";

        $qr = QrCodeService::generateWhatsappQr($this->menu, $text, size: 320);

        return base64_encode($qr);
    }
};
?>

@php
    $video = $menu->video;
    $mediaItems = $menu->getMedia('images');
    $image = $menu->thumbnail;
@endphp

<flux:card @class([
    'group p-0! relative mb-2 space-y-4',
    'space-y-0! border-none!' => $variant == 'hero',
])>

    <a href="{{ route('front.menu.detail', [$menu->category, $menu]) }}">
        <div class="relative overflow-hidden rounded-lg aspect-4/3 mb-0">

            @if($video)
                <video src="{{ $video }}" autoplay muted loop class="w-full h-full object-cover"></video>
            @elseif($mediaItems->count())
                <x-carousel aspect="w-full h-full" duration="5000">
                    @foreach ($mediaItems as $media)
                        <x-carousel.item>
                            <img src="{{ $media->getUrl() }}" alt="{{ $menu->name }}" class="w-full h-full object-contain transform group-hover:scale-105 transition-transform duration-500">
                        </x-carousel.item>
                    @endforeach
                </x-carousel>
            @elseif($image)
                <img src="{{ $image }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
            @elseif(!$video && !$image)
                <img src="{{ asset('images/no_img.png') }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
            @endif

            <div class="absolute top-4 right-4">
                <flux:badge variant="solid" color="fu-navy">{{ $menu->category?->name }}</flux:badge>
            </div>

            <div
                class="absolute bottom-1 left-1 right-1 bg-white/75 backdrop-blur-sm dark:bg-black/50 px-3 py-1 rounded-lg font-bold tracking-wide">
                <span class="text-lg uppercase">{{ $menu->name }}</span>
                <div class="text-sm text-end font-normal">
                    from {{ $menu->tenant?->name }}
                </div>
            </div>
        </div>
    </a>

    <div @class([
        'grid grid-cols-2 gap-4 mt-2 md:mt-4 px-2 md:px-3',
        'hidden' => $variant == 'hero',
    ])>
        <div>
            <flux:modal.trigger name="qr-code-{{ $menu->id }}">
                <img src="data:image/png;base64,{{ $this->qrCode }}" alt="{{ $menu->name }}"
                    class="w-full cursor-pointer hover:shadow">
            </flux:modal.trigger>
            <flux:text class="text-xs text-center"> Updated: {{ $menu->updated_at->isoFormat('dddd, ll') }}
            </flux:text>
        </div>

        <div @class(['flex flex-col justify-between gap-2 pb-4'])>
            <div class="text-xs">
                Tenant: <br />
                <a href="{{ route('front.tenant.detail', $menu->tenant) }}"
                    class="font-semibold hover:underline">{{ $menu->tenant?->name }}</a>
            </div>

            <flux:tooltip :content="ribuan($menu->price)">
                <div class="flex justify-center items-center gap-1">
                    <flux:icon name="banknote" class="w-6 h-6 -rotate-45" />
                    <span class="text-2xl font-bold">{{ short_number($menu->price) }}</span>
                </div>
            </flux:tooltip>

            <p class="text-sm text-stone-500 dark:text-stone-400">
                {{ str($menu->description)->limit(50) }}
                <a href="#"
                    class="font-semibold hover:underline">Selengkapnya...</a>
            </p>
        </div>

        <flux:modal name="qr-code-{{ $menu->id }}" class="w-screen">
            <img src="data:image/png;base64,{{ $this->qrCode }}" alt="{{ $menu->name }}"
                class="w-full h-full object-cover">
        </flux:modal>
    </div>

    <x-order-button :tenant="$menu->tenant" :menu="$menu" />

</flux:card>
