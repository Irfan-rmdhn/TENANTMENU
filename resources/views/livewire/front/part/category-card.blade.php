<aside class="aspect-video rounded-2xl overflow-hidden shadow-xl relative group {{ $width }}">
    <a href="{{ route('front.category.detail', $category->slug) }}" class="w-full h-full flex items-center justify-center bg-{{ randomColor() }}-200">

        <img src="{{ $category->thumbnail }}" alt="{{ $category->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500 opacity-75">

        <div class="absolute top-0 bottom-0 left-0 right-0 p-4 hover:bg-white/50 hover:backdrop-blur-xs flex flex-col items-center justify-center transition-all duration-500 group">
            <div class="w-full flex flex-col justify-center items-center bg-white/50 rounded-xl py-1.5 text-center">
                <h3 class="font-bold text-lg transition-all duration-500 text-stone-600 group-hover:text-gray-900">{{ $category->name }}</h3>
                <p class="text-sm text-stone-600 transition-all duration-500 group-hover:text-gray-900">{{ $category->description }}</p>
            </div>
        </div>

    </a>

</aside>
