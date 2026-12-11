<x-layouts.app.sidebar :title="$title ?? null" :subheading="$subheading ?? null">
    <flux:main class="p-0! pt-2! lg:pt-3!">
        <div class="min-h-full bg-white dark:bg-zinc-900 rounded-tl-lg p-2 lg:p-4 2xl:p-6">
            {{ $slot }}
        </div>
    </flux:main>
</x-layouts.app.sidebar>
