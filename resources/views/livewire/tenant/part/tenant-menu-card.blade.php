<flux:card @class([
    'group p-0! relative space-y-4',
    'space-y-0! border-none!' => $variant == 'hero',
])>
    <a href="{{ route('front.menu.detail', [$menu->category, $menu]) }}">
        <div @class([
            'group relative overflow-hidden transition-all duration-500 aspect-4/3',
            'rounded-t-xl' => $layout === 'board',
            'rounded-l-xl' => $layout === 'list',
        ])>
            @if ($menu->video)
                <video loading="lazy" src="{{ $menu->video->getUrl() }}" autoplay muted loop class="w-full h-full object-cover"></video>
            @elseif($menu->images)
                <img loading="lazy" src="{{ $menu->getFirstMediaUrl('images') }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
            @else
                <img loading="lazy" src="{{ asset($menu->thumbnail) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
            @endif

            <div class="absolute top-4 left-4 flex flex-col gap-1">
                <flux:badge variant="solid" icon="folder-open">
                    {{ $menu->category?->name }}
                </flux:badge>
            </div>

            <div class="absolute bottom-4 left-4 flex flex-col gap-1">
                @foreach ($menu->tags as $tag)
                    <flux:badge variant="solid" :color="randomColor()" icon="tag">
                        {{ $tag->name }}
                    </flux:badge>
                @endforeach
            </div>
            <div class="absolute top-4 right-4 bg-gray-300 p-2 rounded-xl">
                <flux:text :content="ribuan($menu->price)">
                    <div class="flex flex-col justify-center items-center gap-1">
                        <flux:text variant="subtle" class="text-gray-600">Mulai dari</flux:text>
                        <span class="text-xl font-bold" class="text-black">{{ short_number($menu->price) }}</span>
                    </div>
                </flux:text>
            </div>
        </div>
    </a>

</flux:card>
