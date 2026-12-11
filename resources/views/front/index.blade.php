<?php

use App\Services\QrCodeService;
use Livewire\Component;

new #[Livewire\Attributes\Layout('layouts::front')] class extends Component
{
    public function with()
    {
        return [
            'title' => setting('name'),
            'subtitle' => 'Tenant menu platform',
            'qr' => base64_encode(QrCodeService::generateQr(text: 'https://funusantara.com', size: 312)),
        ];
    }
};
?>

<x-slot:title> {{ $title }} </x-slot:title>

<x-slot:subtitle> {{ $subtitle }} </x-slot:subtitle>

<div class="divide-sky-50">
    <!-- Hero -->
    <section class="bg-linear-to-b from-bg-stone-50 to-sky-100 relative pt-10 md:pt-24 overflow-hidden">
        <div class="container flex flex-col md:flex-row justify-center items-center gap-4 md:gap-8 md:pb-16 lg:pb-32">
            <div class="overflow-hidden w-48 md:w-64 rounded-2xl shadow backdrop-blur-xs">
                {{-- <img src="data:image/png;base64,{{ $qr }}" class="h-full w-full" /> --}}
                <img src="{{ asset('images/logo-ikn.webp') }}" class="h-full w-full" />
            </div>

            <div class="space-y-2 md:space-y-4">
                <h1 class="text-5xl md:text-7xl font-bold tracking-tight mb-6 text-balance text-center md:text-start">
                    <div class="font-aclonica flex">
                        <span class="text-green-600 dark:text-green-500">Fu</span>
                        <span class="text-stone-600 dark:text-stone-400">Nusantara</span>
                    </div>
                    <div class="text-orange-600 dark:text-orange-500 text-4xl md:text-5xl">Tenant Guide</div>
                </h1>
                <img src="data:image/png;base64,{{ $qr }}" class="size-40" />
                {{-- <p class="text-lg md:text-xl text-stone-600 dark:text-stone-400 max-w-2xl mx-auto text-balance text-center md:text-start hidden">
                    Binakarya tenant menu. The ultimate platform for cafes, restaurants, and bars to host their menus.
                    Multiple tenants, one seamless experience.
                </p> --}}
            </div>
        </div>
    </section>

    <flux:separator variant="subtle" class="sm:hidden" />

    @island('front-category-gallery')
    <livewire:front::parts.category-gallery heading="Kategori Menu" subheading="Temukan beragam pilihan kategori yang tersedia." />
    @endisland

    @island('front-popular-menu')
    <livewire:front::parts.popular-menu length="6" variant="hero" />
    @endisland

    @island('front-tenant-gallery')
        <livewire:front::parts.tenant-gallery />
    @endisland

    {{-- <livewire:front.part.newsletter /> --}}
</div>
