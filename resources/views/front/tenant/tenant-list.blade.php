<?php

use App\Models\Category;
use App\Models\Tenant;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.front')] class extends Component
{
    public $sort {
        get => cache()->get(request()->ip().'-tenant-list-sort', 'newest');
        set => cache()->put(request()->ip().'-tenant-list-sort', $value);
    }

    public array $selectedCategory = [];

    public string $search = '';

    public function render()
    {
        return $this->view([
            'title' => 'Tenants',
            'subtitle' => 'Tenants yang tersedia ('.Tenant::count().')',
        ]);
    }

    #[Computed]
    public function rows()
    {
        return Tenant::query()
            ->when($this->selectedCategory, function ($query) {
                $query->whereIn('category_id', $this->selectedCategory);
            })
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%');
            })
            ->tap(fn ($q) => match ($this->sort) {
                'oldest' => $q->orderBy('created_at', 'asc'),
                'popular' => $q->orderBy('hit', 'desc'),
                'a-z' => $q->orderBy('name', 'asc'),
                'z-a' => $q->orderBy('name', 'desc'),
                default => $q->latest(),
            })
            ->paginate(12);
    }

    #[Computed]
    public function categories()
    {
        return Category::where('module', 'tenant')->get();
    }

    #[Computed]
    public function sortLabel()
    {
        return match ($this->sort) {
            'oldest' => 'Terlama',
            'popular' => 'Terpopuler',
            'a-z' => 'Alphabetical (A-Z)',
            'z-a' => 'Alphabetical (Z-A)',
            default => 'Terbaru',
        };
    }
};
?>

<x-slot:title>
    {{ $title }}
</x-slot:title>

<x-slot:subtitle>
    {{ $subtitle }}
</x-slot:subtitle>

<section class="container space-y-8 mb-10">

    <x-front.heading :title="$title" :subtitle="$subtitle" :backgrounds="$this->rows->pluck('thumbnail')->toArray()" />

    <div class="flex flex-col md:flex-row justify-between gap-2 md:gap-6">
        <div class="grow shrink-0">
            <flux:input type="search" wire:model.live.debounce.1000ms="search" placeholder="Cari tenant..." icon="magnifying-glass" />
        </div>

        <div class="flex flex-col md:flex-row gap-2 shrink-0">
            <flux:dropdown hover>
                <flux:button icon:trailing="arrow-down-up" class="w-full md:w-auto">Sort by</flux:button>

                <flux:menu>
                    <flux:menu.radio.group wire:model.live="sort">
                        <flux:menu.radio value="newest">Terbaru</flux:menu.radio>
                        <flux:menu.radio value="oldest">Terlama</flux:menu.radio>
                        <flux:separator />
                        <flux:menu.radio value="a-z">Alphabetical (a-z)</flux:menu.radio>
                        <flux:menu.radio value="z-a">Alphabetical (z-a)</flux:menu.radio>
                        <flux:separator />
                        <flux:menu.radio value="popular">Terpopuler</flux:menu.radio>
                    </flux:menu.radio.group>
                </flux:menu>
            </flux:dropdown>

            <flux:dropdown position="bottom" align="end" hover>
                <flux:button
                    icon="tags"
                    icon:variant="micro"
                    icon:class="text-zinc-400"
                    class="w-full md:w-auto"
                >
                    Kategori

                    <x-slot name="iconTrailing">
                        <flux:badge size="sm" class="-mr-1">
                            <span x-text="$wire.selectedCategory.length" class="tabular-nums">&nbsp;</span>
                        </flux:badge>
                    </x-slot>
                </flux:button>

                <flux:popover class="w-full max-w-5xl flex flex-col gap-4 shadow-xl">
                    <flux:checkbox.group wire:model.live="selectedCategory" label="Kategori" variant="cards" class="flex flex-wrap lg:*:data-flux-checkbox-cards:basis-[24%]">
                        @foreach($this->categories as $category)
                            <flux:checkbox :value="$category->id" class="p-2!">
                                <flux:checkbox.indicator />

                                <div class="flex-1">
                                    <flux:heading class="leading-4">{{ $category->name }}</flux:heading>
                                    <flux:text size="sm" class="mt-2">{{ $category->description }}</flux:text>
                                </div>
                            </flux:checkbox>
                        @endforeach
                    </flux:checkbox.group>

                    <flux:separator variant="subtle" />

                    <flux:button
                        variant="subtle"
                        size="sm"
                        class="justify-start -m-2 px-2!"
                        wire:click="$set('selectedCategory', [])"
                    >
                        Kosongkan filter
                    </flux:button>
                </flux:popover>
            </flux:dropdown>
        </div>
    </div>



    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 2xl:gap-8">
        @forelse($this->rows as $tenant)
            <livewire:front::parts.tenant-card :$tenant :key="$tenant->id" />
        @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-3">
                <x-no-data-available icon="store" text="Tidak ada tenant tersedia" />
            </div>
        @endforelse
    </div>

    <flux:pagination :paginator="$this->rows" />
</section>
