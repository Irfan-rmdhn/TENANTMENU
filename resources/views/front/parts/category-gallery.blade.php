<?php

use Livewire\Component;
use App\Models\Category;

new class extends Component
{
    public $heading;

    public $subheading;

    public function with()
    {
        return [
            'categories' => Category::query()
                ->where('module', 'menu')
                // ->whereNotNull('media_path')
                ->withCount('menus')
                // ->orderBy('menus_count', 'desc')
                ->inRandomOrder()
                ->take(6)
                ->get(),
        ];
    }
};
?>

<section class="relative overflow-hidden border-b border-stone-200 dark:border-stone-800 pb-14 pt-5 md:pt-20">
    <!-- Hero Image Grid -->
    <div class="container mb-14">
        @if($heading)
        <flux:heading level="2" class="sm:hidden text-4xl! font-light font-aclonica text-center">
            <x-two-color-word :text="$heading"/>
            <flux:subheading class="text-lg! font-serif text-center">{{ $subheading }}</flux:subheading>
        </flux:heading>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-8 opacity-90">
            <div class="col-span-1 space-y-4 md:space-y-8">

                <div class="aspect-video rounded-2xl overflow-hidden shadow-xl relative">
                    <a href="{{ route('front.category.detail', $categories[0]->slug) }}" class="w-full h-full flex items-center justify-center bg-{{ randomColor() }}-200">
                        <img src="{{ $categories[0]->thumbnail }}" alt="{{ $categories[0]->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-0 bottom-0 left-0 right-0 p-4 bg-white/25 hover:bg-white/50 hover:backdrop-blur-xs flex flex-col items-center justify-center transition-all duration-500 group">
                            <div class="w-full flex flex-col justify-center items-center bg-white/50 backdrop-blur-xs rounded-xl py-1.5 text-center">
                                <h3 class="font-bold text-lg transition-all duration-500 text-stone-500 group-hover:text-gray-900">{{ $categories[0]->name }}</h3>
                                <p class="text-sm text-stone-500 transition-all duration-500 group-hover:text-gray-900">{{ $categories[0]->description }}</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="aspect-video rounded-2xl overflow-hidden shadow-xl relative">
                    <a href="{{ route('front.category.detail', $categories[1]->slug) }}" class="w-full h-full flex items-center justify-center bg-{{ randomColor() }}-200">
                        <img src="{{ $categories[1]->thumbnail }}" alt="{{ $categories[1]->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-0 bottom-0 left-0 right-0 p-4 bg-white/25 hover:bg-white/50 hover:backdrop-blur-xs flex flex-col items-center justify-center transition-all duration-500 group">
                            <div class="w-full flex flex-col justify-center items-center bg-white/50 backdrop-blur-xs rounded-xl py-1.5 text-center">
                                <h3 class="font-bold text-lg transition-all duration-500 text-stone-500 group-hover:text-gray-900">{{ $categories[1]->name }}</h3>
                                <p class="text-sm text-stone-500 transition-all duration-500 group-hover:text-gray-900">{{ $categories[1]->description }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-span-1 space-y-4 md:space-y-8">
                @if($heading)
                <flux:heading level="2" class="hidden md:block text-4xl! font-light font-aclonica text-center">
                    <x-two-color-word :text="$heading"/>
                    <flux:subheading class="text-lg! font-serif text-center">{{ $subheading }}</flux:subheading>
                </flux:heading>
                @endif

                <div class="aspect-video rounded-2xl overflow-hidden shadow-xl relative">
                    <a href="{{ route('front.category.detail', $categories[2]->slug) }}" class="w-full h-full flex items-center justify-center bg-{{ randomColor() }}-200">
                        <img src="{{ $categories[2]->thumbnail }}" alt="{{ $categories[2]->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-0 bottom-0 left-0 right-0 p-4 bg-white/25 hover:bg-white/50 hover:backdrop-blur-xs flex flex-col items-center justify-center transition-all duration-500 group">
                            <div class="w-full flex flex-col justify-center items-center bg-white/50 backdrop-blur-xs rounded-xl py-1.5 text-center">
                                <h3 class="font-bold text-lg transition-all duration-500 text-stone-500 group-hover:text-gray-900">{{ $categories[2]->name }}</h3>
                                <p class="text-sm text-stone-500 transition-all duration-500 group-hover:text-gray-900">{{ $categories[2]->description }}</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="w-full h-24 rounded-2xl overflow-hidden shadow-xl">
                    <flux:button href="{{ route('front.category.index') }}" variant="primary" class="w-full h-full text-lg! backdrop-blur-xs">
                        Lihat kategori lainnya
                    </flux:button>
                </div>
            </div>

            <div class="col-span-1 space-y-4 md:space-y-8 hidden md:block">
                <div class="aspect-video rounded-2xl overflow-hidden shadow-xl relative">
                    <a href="{{ route('front.category.detail', $categories[3]->slug) }}" class="w-full h-full flex items-center justify-center bg-{{ randomColor() }}-200">
                        <img src="{{ $categories[3]->thumbnail }}" alt="{{ $categories[3]->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-0 bottom-0 left-0 right-0 p-4 bg-white/25 hover:bg-white/50 hover:backdrop-blur-xs flex flex-col items-center justify-center transition-all duration-500 group">
                            <div class="w-full flex flex-col justify-center items-center bg-white/50 backdrop-blur-xs rounded-xl py-1.5 text-center">
                                <h3 class="font-bold text-lg transition-all duration-500 text-stone-500 group-hover:text-gray-900">{{ $categories[3]->name }}</h3>
                                <p class="text-sm text-stone-500 transition-all duration-500 group-hover:text-gray-900">{{ $categories[3]->description }}</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="aspect-video rounded-2xl overflow-hidden shadow-xl relative">
                    <a href="{{ route('front.category.detail', $categories[4]->slug) }}" class="w-full h-full flex items-center justify-center bg-{{ randomColor() }}-200">
                        <img src="{{ $categories[4]->thumbnail }}" alt="{{ $categories[4]->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-0 bottom-0 left-0 right-0 p-4 bg-white/25 hover:bg-white/50 hover:backdrop-blur-xs flex flex-col items-center justify-center transition-all duration-500 group">
                            <div class="w-full flex flex-col justify-center items-center bg-white/50 backdrop-blur-xs rounded-xl py-1.5 text-center">
                                <h3 class="font-bold text-lg transition-all duration-500 text-stone-500 group-hover:text-gray-900">{{ $categories[4]->name }}</h3>
                                <p class="text-sm text-stone-500 transition-all duration-500 group-hover:text-gray-900">{{ $categories[4]->description }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
