<?php

use App\Models\Tenant;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Str;

new #[Layout('layouts.front')] class extends Component
{
    public Tenant $tenant;
};
?>

<x-slot:title>{{ $tenant->name }}</x-slot:title>
<x-slot:subtitle>{{ Str::limit($tenant->description, 157) }}</x-slot:subtitle>

<section class="container space-y-8 mb-10">
    <div class="relative">
        <x-front.heading :title="$tenant->name" :subtitle="$tenant->description" :backgrounds="$tenant->photo ?? $tenant->thumbnail">
            <div class="absolute right-2">
                <a href="https://wa.me/{{$tenant->whatsapp_number}}?text=Halo {$tenant->name}, perkenalkan saya" class="w-auto hidden md:flex items-center gap-2 bg-[#25D366] hover:bg-[#25D366]/80 rounded-xl py-2 px-3 mt-2 text-green-800 cursor-pointer">
                    <flux:icon name="whatsapp" class="fill-green-800"></flux:icon>
                    Hubungi Tenant
                </a>
            </div>
        </x-front.heading>

        <div class="absolute top-2 right-2">
            @island(lazy: true)
            <livewire:widgets::page-hit-tracker :model="$tenant" />
            @endisland
        </div>
    </div>

    <div class="w-full sm:hidden">
        <a href="https://wa.me/{{$tenant->whatsapp_number}}?text=Halo {$tenant->name}, perkenalkan saya" class="w-auto flex justify-center items-center gap-2 bg-[#25D366] hover:bg-[#25D366]/80 rounded-xl py-2 px-3 mt-2 text-green-800 cursor-pointer">
            <flux:icon name="whatsapp" class="fill-green-800"></flux:icon>
            Hubungi Tenant
        </a>
    </div>

    @forelse ($tenant->menus as $menu)
        <livewire:front::parts.menu-card-list :$menu :key="$menu->id" :lazy="$loop->iteration > 3 ? true : false" />
    @empty
        <flux:card class="flex flex-col">
            <flux:icon name="store" icon:variant="outline" class="stroke-1 w-24 h-24 mx-auto animate-pulse" />
            <p class="text-lg text-center">Mohon maaf, tidak ada menu yang tersedia.</p>
        </flux:card>
    @endforelse
</section>
