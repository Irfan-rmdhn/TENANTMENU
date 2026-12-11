<x-layouts.front.header :title="$title ?? null" :subtitle="$subtitle ?? null">

    <flux:main class="p-0!">
        <aside @class(["container py-6 px-2", "hidden" => request()->routeIs('home')])>
            <x-breadcrumb :title="$title ?? null" :subtitle="$subtitle ?? null"/>
        </aside>

        {{ $slot }}

        <livewire:front.part.cta />

        <footer class="bg-[#4A6759] **:text-slate-100 dark:bg-stone-800 text-center py-3 inset-shadow-2xs flex flex-col gap-1 items-center">
            <flux:navbar class="flex flex-col md:flex-row gap-0 md:gap-2 py-0!">
                <flux:navbar.item :href="route('home')">Home</flux:navbar.item>
                <flux:navbar.item href="#">About</flux:navbar.item>
                <flux:navbar.item href="#">Contact</flux:navbar.item>
                <flux:navbar.item href="#">Kebijakan Privasi</flux:navbar.item>
                <flux:navbar.item href="#">Syarat dan Ketentuan</flux:navbar.item>
                <flux:navbar.item :href="route('login')">Login</flux:navbar.item>
            </flux:navbar>

            <div class="text-sm">
                &copy; {{ date('Y') }} <a href="{{ config('app.url') }}" class="hover:underline font-semibold">{{ config('app.name') }}</a>. All rights reserved.
            </div>
        </footer>
    </flux:main>

</x-layouts.front.header>
