<div
    x-show="activeSlide === Array.from($el.parentElement.children).indexOf($el)"
    x-transition:enter="transition transform duration-500 ease-in-out"
    x-transition:enter-start="opacity-0 scale-95"
    x-transition:enter-end="opacity-100 scale-100"
    x-transition:leave="transition transform duration-500 ease-in-out"
    x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-95"
    data-slide
    class="absolute inset-0 w-full h-full"
    style="display: none;"
>
    <!-- Use style="display: none;" to prevent flicker before Alpine loads, handled by x-show -->
    {{ $slot }}
</div>
