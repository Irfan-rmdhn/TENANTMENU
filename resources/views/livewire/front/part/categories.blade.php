<aside class="space-y-2">
    <div class="w-full flex flex-wrap justify-center items-center gap-2">
        @foreach ($categories as $tag)
        <flux:button class="rounded-xl! py-3!" icon="tag" icon:variant="outline" :href="route('front.category.detail', $tag->slug)">
            {{ $tag->name }}
            <flux:text class="text-xs! truncate text-truncate">{{ $tag->description }}</flux:text>
        </flux:button>
        @endforeach
    </div>

    <flux:separator variant="subtle" />

    <div class="w-full text-center">
        <a href="{{ route('front.category.index') }}" class="w-full text-center text-green-300 hover:font-semibold">
            {{ __('See all') }}
        </a>
    </div>
</aside>
