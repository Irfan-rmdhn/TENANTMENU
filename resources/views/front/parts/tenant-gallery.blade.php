<?php

use App\Models\Tenant;
use Livewire\Component;
use Livewire\Attributes\Computed;

new class extends Component
{
    #[Computed]
    public function tenants()
    {
        return Tenant::query()
            ->with('menus')
            ->withCount('menus')
            // ->inRandomOrder()
            ->take(6)
            // ->having('menus_count', '>', 0)
            ->latest()
            ->get();
    }
};
?>

<section @class(["bg-linear-to-tr from-white to-sky-100  relative overflow-hidden border-b border-stone-200 dark:border-stone-800 py-24", "hidden" => $this->tenants->count() < 6])>
    <div class="container">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-1 hover:opacity-0 transition-opacity duration-500">
            <div class="backdrop-blur-sm p-10 rounded-lg rounded-tl-4xl rounded-br-4xl bg-white/50 dark:bg-stone-900/50 shadow">
                <flux:heading level="4" size="xl" class="font-aclonica text-3xl! md:text-5xl! text-end">
                    <span class="text-green-600 dark:text-green-500">Daftar</span>
                    <span class="text-stone-600 dark:text-stone-400">Tenant</span>
                </flux:heading>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 opacity-90 relative">

            <div class="col-span-1 space-y-4 md:space-y-8 mt-40">
                @forelse($this->tenants as $tenant)
                <div class="aspect-3/4 rounded-lg rounded-tl-4xl rounded-br-4xl overflow-hidden shadow-xl relative group hover:z-10">
                    <a href="{{ route('front.tenant.detail', $tenant) }}">
                        <img src="{{ $tenant->thumbnail }}" alt="Coffee" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                        <div class="absolute top-0 right-0 p-4 opacity-50 group-hover:opacity-100 transition-opacity duration-500">
                            <flux:badge variant="solid" :color="randomColor()">{{ $tenant->category?->name }}</flux:badge>
                        </div>

                        <div class="absolute inset-0 bg-linear-to-t from-black/80 via-black/40 to-transparent opacity-50 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-6 group-hover:z-11">
                            <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                <h3 class="text-2xl font-bold text-white mb-1">{{ $tenant->name }}</h3>
                                <p class="text-stone-200 text-sm font-medium">{{ $tenant->menus_count }} Menu</p>
                            </div>
                        </div>
                    </div>
                    </a>
                    @if(in_array($loop->iteration, [1,3,5]))
                    </div>
                    <div @class([
                        "col-span-1 space-y-4 md:space-y-8",
                        "mt-9" => $loop->iteration == 4,
                        "mt-30" => $loop->iteration == 5
                    ])>
                    @endif
                @empty
                <div class="col-span-1 space-y-4 md:space-y-8 mt-48">
                    <x-no-data-available icon="store" text="Mohon maaf, tidak ada tenant yang tersedia" />
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
