<div class="flex aspect-square size-10 items-center justify-center rounded-md">
    {{-- <x-app-logo-icon class="size-5 fill-current text-white dark:text-black" /> --}}
    <img src="{{ asset('images/logo.webp') }}" alt="Logo" class="w-full h-full object-cover">
</div>
<div class="grid flex-1 text-start">
    <div class="mb-0 truncate leading-tight font-semibold">
        {{ setting('name') }}
    </div>
    <div class="mb-0 truncate leading-tight text-xs">
        {{ setting('description') }}
    </div>
</div>
