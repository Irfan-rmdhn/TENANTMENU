<?php

use App\Models\Tenant;
use Livewire\Component;
use Livewire\Attributes\Computed;

new class extends Component
{
    public Tenant $tenant;

    #[Computed]
    public function menus()
    {
        return $this->tenant->menus()->inRandomOrder()->limit(3)->get();
    }
};
?>

@placeholder
<flux:skeleton.group animate="shimmer">
<aside class="group relative flex flex-col h-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-3xl overflow-hidden hover:shadow-xl hover:shadow-zinc-200/50 dark:hover:shadow-black/50 transition-all duration-300 ease-out transform hover:scale-105">
    {{-- Image Container --}}
    <div class="relative h-56 w-full overflow-hidden shrink-0">

        <div class="w-full h-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-400">
            <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>

        {{-- Category Badge --}}
        <div class="absolute top-4 left-4">
            <flux:skeleton.line class="w-1/4" />
        </div>

        {{-- Overlay Gradient --}}
        <div class="absolute inset-x-0 bottom-0 h-24 bg-linear-to-t from-black/60 to-transparent opacity-60"></div>
    </div>

    {{-- Content --}}
    <div class="flex-1 flex flex-col p-6">
        <div class="flex-1 space-y-3">
            <flux:skeleton.line class="h-12" />

            <flux:skeleton.line class="w-full" />
            <flux:skeleton.line class="w-1/2" />
        </div>

        {{-- Footer --}}
        <div class="mt-6 flex items-center justify-between pt-4 border-t border-zinc-100 dark:border-zinc-800">
            <flux:spacer />
            <flux:button variant="filled" icon:trailing="arrow-right" icon:variant="micro" icon:class="text-zinc-400" class="w-full md:w-auto">
                Lihat Profil
            </flux:button>
        </div>
    </div>
</aside>
</flux:skeleton.group>
@endplaceholder

<aside class="group relative flex flex-col h-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-3xl overflow-hidden hover:shadow-xl hover:shadow-zinc-200/50 dark:hover:shadow-black/50 transition-all duration-300 ease-out">
    {{-- Image Container --}}
    <div class="relative h-56 w-full overflow-hidden shrink-0">
        @if($tenant->thumbnail)
            <img src="{{ $tenant->thumbnail }}" alt="{{ $tenant->name }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
        @else
            <div class="w-full h-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-400">
                <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        @endif

        {{-- Category Badge --}}
        @if($tenant->category)
            <div class="absolute top-4 left-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/90 dark:bg-black/80 backdrop-blur-sm text-zinc-900 dark:text-white border border-white/20 shadow-sm">
                    {{ $tenant->category->name }}
                </span>
            </div>
        @endif

        {{-- Overlay Gradient --}}
        <div class="absolute inset-x-0 bottom-0 h-24 bg-linear-to-t from-black/60 to-transparent opacity-60"></div>
    </div>

    {{-- Content --}}
    <div class="flex-1 flex flex-col p-6">
        <div class="flex-1 space-y-3">
            <h3 class="text-xl font-bold text-zinc-900 dark:text-zinc-50 tracking-tight group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">
                <a href="{{ route('front.tenant.detail', $tenant) }}" class="focus:outline-none">
                    <span class="absolute inset-0" aria-hidden="true"></span>
                    {{ $tenant->name }}
                </a>
            </h3>

            <p class="text-sm text-zinc-600 dark:text-zinc-400 line-clamp-2 leading-relaxed">
                {{ $tenant->description ?: 'Nikmati hidangan lezat dan suasana nyaman dari kasmi '.$tenant->name }}
            </p>
        </div>

        @island('tenant-'. $tenant->id . '-menus', lazy: true)
        <div class="hidden md:grid grid-cols-3 mt-3 divide-x divide-zinc-100 dark:divide-zinc-800 -mx-6" wire:poll.5s>
            @placeholder
            <flux:icon.loading />
            @endplaceholder
            @foreach ($this->menus as $menu)
                <a href="#" @class(["max-h-32 overflow-hidden relative", "col-span-3" => $this->menus->count() == 1])>
                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center text-white text-center">
                        {{ $menu->name }}
                    </div>

                    <img src="{{ $menu->thumbnail }}" alt="{{ $menu->name }}" class="w-full object-cover transition-all duration-300 hover:scale-105">
                </a>
            @endforeach
        </div>
        @endisland

        {{-- Footer --}}
        <div class="flex items-center justify-between pt-4 border-t border-zinc-100 dark:border-zinc-800">
            <flux:button.group>
                <flux:button size="sm" icon="eye" icon:variant="outline">
                    {{ $tenant->hit }}
                </flux:button>
            </flux:button.group>
            <flux:spacer />
            <flux:button variant="filled" icon:trailing="arrow-right" icon:variant="micro" icon:class="text-zinc-400" class="w-full md:w-auto">
                Lihat Profil
            </flux:button>
        </div>
    </div>
</aside>
