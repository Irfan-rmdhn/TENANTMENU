<?php

use App\Models\Category;
use App\Models\TenantMenu;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Services\QrCodeService;

new #[Layout('layouts.front')] class extends Component
{
    public Category $category;

    public TenantMenu $menu;

    public function mount(Category $category, TenantMenu $menu)
    {
        abort_if(!$menu->tenant, 404);
        $this->category = $category;
        $this->menu = $menu;
    }

    public function with()
    {
        return [
            'title' => $this->menu->name.' by '.$this->menu->tenant->name,
            'subtitle' => $this->menu->description,
        ];
    }

    #[Computed]
    public function qrCode()
    {
        $text = urlencode("Halo {$this->menu->tenant->name}, saya ingin memesan menu {$this->menu->name}");

        $qr = QrCodeService::generateWhatsappQr($this->menu, $text, size: 320);

        return base64_encode($qr);
    }

    #[Computed]
    public function tenant()
    {
        return $this->menu->tenant()->withCount('menus')->first();
    }

    #[Computed]
    public function otherMenus($limit = 6)
    {
        return TenantMenu::where('tenant_id', $this->menu->tenant_id)->where('id', '!=', $this->menu->id)->inRandomOrder()->limit($limit)->get();
    }
};
?>

@php
    $video = $menu->video;
    $mediaItems = $menu->getMedia('images');
    $image = $menu->thumbnail;
@endphp

<x-slot:title> {{ $title }} </x-slot:title>

<x-slot:subtitle> {{ $subtitle }} </x-slot:subtitle>

<section class="container space-y-4 md:space-y-6 mb-10">

    <div class="flex flex-col md:flex-row gap-4 md:gap-8">
        <div class="w-full md:w-2/5 relative space-y-2">
            <div class="rounded-xl shadow-xl drop-shadow-lg border border-stone-600/50 overflow-hidden relative">
                <x-carousel aspect="aspect-square" duration="5000" :thumbs="true" stop-on-hover=true>
                    @if($video)
                        <x-carousel.item>
                            <video src="{{ $video }}" autoplay muted loop class="w-full h-full object-cover"></video>
                        </x-carousel.item>
                    @endif

                    @if($image)
                        <x-carousel.item>
                            <img src="{{ $image }}" alt="{{ $menu->name }}" class="w-full h-full object-contain transform group-hover:scale-105 transition-transform duration-500">
                        </x-carousel.item>
                    @endif

                    @if($mediaItems->count())
                        @foreach ($mediaItems as $media)
                            <x-carousel.item>
                                <img src="{{ $media->getUrl() }}" alt="{{ $menu->name }}" class="w-full h-full object-contain transform group-hover:scale-105 transition-transform duration-500">
                            </x-carousel.item>
                        @endforeach
                    @endif

                    <x-carousel.item>
                        {{-- <livewire:widgets::wa-qr-code :$menu :footer="$title" size="320" lazy /> --}}
                        <div class="p-2 bg-white rounded-lg shadow">
                            <img src="data:image/png;base64,{{ $this->qrCode }}" alt="QR Code" class="object-cover w-full h-full">
                        </div>
                    </x-carousel.item>
                </x-carousel>
            </div>
        </div>
        <div class="w-full md:w-3/5 pt-6 space-y-2 md:space-y-4 flex flex-col">
            <flux:heading level="1" class="text-2xl! md:text-4xl! font-semibold mb-2">
                {{ $title }}
            </flux:heading>

            <div class="flex items-center gap-2">

                <flux:dropdown hover position="bottom" align="start" offset="-16" gap="10">
                    {{-- <flux:profile
                        class="cursor-pointer"
                        :name="$this->tenant->name"
                        :initials="initials($this->tenant->name)"
                        :avatar="$this->tenant->thumbnail"
                    /> --}}

                    <flux:button size="sm" icon="store" icon:variant="outline" class="rounded-full!" tooltip="Nama Tenant {{ $this->tenant->name }}">
                        {{ $this->tenant->name }}
                    </flux:button>

                    <flux:popover class="w-auto md:max-w-[50vw] flex flex-col gap-3 rounded-xl shadow-xl">
                        <div class="flex items-center gap-2 relative">
                            <flux:avatar size="lg" name="{{ $this->tenant->name }}" :src="$this->tenant->thumbnail" />
                            <flux:heading size="lg">
                                {{ $this->tenant->name }}
                                <flux:subheading>Jumlah Menu: {{ $this->tenant->menus_count }}</flux:subheading>
                            </flux:heading>

                            <div class="absolute right-0 top-1/2 -translate-y-1/2">
                                <flux:button size="sm" variant="primary" class="rounded-full!" :href="route('front.tenant.detail', $this->tenant)">
                                    Kunjungi
                                </flux:button>
                            </div>
                        </div>

                        <flux:separator />

                        <div class="flex flex-col gap-2">
                            <flux:heading size="sm">Menu lainnya dari {{ $this->tenant->name }}:</flux:heading>
                            <div class="flex gap-2">
                                @foreach ($this->otherMenus as $om)
                                    <a href="{{ route('front.menu.detail', [$om->category,$om]) }}">
                                        <div class="aspect-square size-32 relative">
                                            <img src="{{ $om->thumbnail }}" alt="{{ $om->name }}"
                                                class="w-full h-full object-cover rounded">
                                            <div
                                                class="absolute left-0 right-0 top-0 bottom-0 flex items-center justify-center">
                                                <div class="bg-white/50 backdrop-blur-xs w-full text-center px-2 py-1">
                                                    {{ $om->name }}
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </flux:popover>
                </flux:dropdown>

                <flux:button size="sm" icon="tag" icon:variant="outline" class="rounded-full!" tooltip="Kategori" :href="route('front.category.detail', $menu->category)">
                    {{ $menu->category?->name }}
                </flux:button>

                @island(lazy: true)
                    <livewire:widgets::page-hit-tracker :model="$menu" />
                @endisland
            </div>

            <div class="w-full h-full flex justify-between items-center gap-4">
                <div class="shrink-0">
                    <p>{{ $menu->description }}</p>
                </div>

                <flux:tooltip :content="'Rp.' .ribuan($menu->price)">
                    <div class="flex justify-center items-center gap-1">
                        <flux:icon name="banknote" class="w-6 h-6 -rotate-45" />
                        <span class="text-2xl font-bold">{{ short_number($menu->price) }}</span>
                    </div>
                </flux:tooltip>
            </div>

            <flux:spacer />


            <div class="w-full flex flex-col gap-2">
                <flux:separator variant="subtle" />

                <flux:heading size="sm">Menu lainnya dari {{ $this->tenant->name }}:</flux:heading>

                <div class="flex gap-2">
                    @foreach ($this->otherMenus as $om)
                        <a href="{{ route('front.menu.detail', [$om->category,$om]) }}" class="aspect-video relative">
                            <img src="{{ $om->thumbnail }}" alt="{{ $om->name }}"
                                class="w-full h-full object-cover rounded">
                            <div
                                class="absolute left-0 right-0 top-0 bottom-0 flex items-center justify-center">
                                <div class="bg-white/50 backdrop-blur-xs w-full text-center px-2 py-1">
                                    {{ $om->name }}
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <x-order-button :tenant="$menu->tenant" :$menu />
        </div>
    </div>
</section>

