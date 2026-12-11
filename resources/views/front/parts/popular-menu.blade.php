<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\TenantMenu;

new class extends Component
{
    public $variant = 'default';

    public $length = 3;

    // public function mount($variant = 'default')
    // {
    //     $this->variant = $variant;
    // }

    public function with()
    {
        return [
            'title' => 'Menu Populer',
            'subtitle' => 'Temukan beragam pengalaman kuliner yang ditawarkan oleh kafe, restoran, dan banyak lagi di <b>'.config('app.name').'</b>.',
        ];
    }

    #[Computed]
    public function menus()
    {
        return TenantMenu::query()
            ->has('tenant')
            ->with('category')
            ->inRandomOrder()
            ->take($this->length - 1)
            ->get();
    }
};
?>

<section id="popular-menu" @class(["bg-white dark:bg-black", "pt-2 pb-2 rounded-xl" => $variant == 'default', "pt-12 pb-24" => $variant == 'hero'])>
    <div class="container">
        <div @class(["flex flex-col md:flex-row justify-between items-center gap-6", "rounded-xl mb-4" => $variant == 'default', "mb-12" => $variant == 'hero'])>
            <div class="shrink-0">
                <h3 @class(["text-4xl font-bold font-aclonica mb-4"])><x-two-color-word :text="$title"/></h3>
                <p @class(["text-stone-600 dark:text-stone-400"])>{!! $subtitle !!}</p>
            </div>
            <flux:button href="{{ route('front.menu.index') }}" class="font-medium hover:text-orange-600 hidden! md:flex! items-center gap-1 transition-colors" icon:trailing="chevron-right" icon:variant="outline">
                View all menus
            </flux:button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse ($this->menus as $menu)
                <livewire:front::parts.menu-card-grid :$menu :key="$menu->id" :$variant />

                @if($loop->last)
                    <div class="w-full h-full rounded-2xl overflow-hidden flex items-center">
                        <flux:button href="{{ route('front.menu.index') }}" variant="primary" icon:trailing="chevrons-right" class="w-full h-24! text-lg! backdrop-blur-xs">
                            Lihat menu lainnya
                        </flux:button>
                    </div>
                @endif
            @empty
            <div class="col-span-1 md:col-span-3">
                <x-no-data-available icon="cooking-pot" text="Mohon maaf, tidak ada menu yang tersedia" />
            </div>
            @endforelse
        </div>

        <div class="mt-6">
            <flux:button variant="primary" color="blue" href="{{ route('front.menu.index') }}" class="font-medium hover:text-orange-600 w-full sm:hidden! md:flex items-center gap-1 transition-colors" icon:trailing="chevron-right" icon:variant="outline">
                View all menus
            </flux:button>
        </div>
    </div>
</section>
