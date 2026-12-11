<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use App\Models\Category;
use Livewire\WithPagination;

new #[Layout('layouts.front')] class extends Component
{
    use WithPagination;

    #[Computed]
    public function categories()
    {
        return Category::where('module', 'menu')->where('is_active', true)->paginate(9);
    }

    public function with()
    {
        return [
            'title' => 'Kategori',
            'subtitle' => 'Kategori menu yang tersedia ('.$this->categories->total().')',
        ];
    }
};
?>

<x-slot:title> {{ $title }} </x-slot:title>

<x-slot:subtitle> {{ $subtitle }} </x-slot:subtitle>

<section class="container space-y-8 mb-10">
    <x-front.heading :title="$title" :subtitle="$subtitle" :backgrounds="$this->categories->pluck('thumbnail')->toArray()" />

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 2xl:gap-8">
        @forelse($this->categories as $category)
            <livewire:front.part.category-card :$category :key="$category->id" />
        @empty
        <div class="col-span-1 md:col-span-2 lg:col-span-3">
            <x-no-data-available icon="tags" text="Tidak ada kategori yang tersedia" />
        </div>
        @endforelse
    </div>

    <flux:pagination :paginator="$this->categories" />
</section>
