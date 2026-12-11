<?php

use App\Models\Category;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.front')] class extends Component
{
    use WithPagination;

    public Category $category;

    public $sortBy = 'created_at|desc';

    public function mount($category)
    {
        $this->category = $category->load('qrCodes');
    }

    #[Computed]
    public function menus()
    {
        $sortColumn = explode('|', $this->sortBy)[0];
        $sortDirection = explode('|', $this->sortBy)[1];

        return $this->category->menus()
            ->has('tenant')
            ->orderBy($sortColumn, $sortDirection)
            ->paginate(12);
    }

    public function with()
    {
        return [
            'title' => $this->category?->name,
            'subtitle' => 'Kategori menu',
        ];
    }
};
?>

<x-slot:title> {{ $category->name }} </x-slot:title>

<x-slot:subtitle> {{ $category->description }} </x-slot:subtitle>

<section class="container space-y-4 mb-10">
    <div class="relative">
        <x-front.heading :title="$category->name" :subtitle="$category->description" :backgrounds="[$category->thumbnail]" />
        <div class="absolute top-2 right-2">
            @island(lazy: true)
            <livewire:widgets::page-hit-tracker :model="$category" />
            @endisland
        </div>
    </div>

    <div class="flex justify-between items-center">
        <div>
            Total: {{ $this->menus->total() }} item(s)
        </div>

        <div>
            <flux:dropdown>
                <flux:button icon:trailing="chevron-down">Sort by</flux:button>

                <flux:menu>
                    <flux:menu.radio.group wire:model.live="sortBy">
                        <flux:menu.radio value="created_at|desc">Terbaru</flux:menu.radio>
                        <flux:menu.radio value="created_at|asc">Terlama</flux:menu.radio>

                        <flux:separator variant="subtle" />

                        <flux:menu.radio value="price|desc">Harga Terendah</flux:menu.radio>
                        <flux:menu.radio value="price|asc">Harga Tertinggi</flux:menu.radio>
                    </flux:menu.radio.group>
                </flux:menu>
            </flux:dropdown>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-2 md:gap-5">
        @forelse ($this->menus as $menu)
            <livewire:front::parts.menu-card-grid :$menu :key="$menu->id" :lazy="$loop->iteration > 3 ? true : false" />
        @empty
        <div class="col-span-1 md:col-span-3">
            <x-no-data-available icon="cooking-pot" text="Mohon maaf, tidak ada menu yang tersedia" />
        </div>
        @endforelse
    </div>

    <flux:pagination :paginator="$this->menus" />

</section>

