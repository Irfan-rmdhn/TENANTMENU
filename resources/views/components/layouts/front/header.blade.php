<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="front antialiased bg-stone-50 dark:bg-stone-950 text-stone-900 dark:text-stone-50 selection:bg-orange-500 selection:text-white *:[grid-area='main']:p-0! relative">
        <div class="absolute top-0 left-0 w-[100px] h-[250px] bg-contain bg-center bg-no-repeat opacity-50" style="background-image: url('{{ asset('images/bg-tree.webp') }}');"></div>
        {{-- <div class="absolute top-1/2 -translate-y-1/2 right-0 rotate-180 w-[100px] h-[250px] bg-contain bg-center bg-no-repeat opacity-50" style="background-image: url('{{ asset('images/bg-tree.webp') }}');"></div> --}}

        <flux:header container class="bg-stone-50 dark:bg-stone-950">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <a href="{{ route('home') }}" class="ms-2 me-5 flex items-center space-x-2 rtl:space-x-reverse lg:ms-0" wire:navigate>
                <x-app-logo />
            </a>

            <flux:spacer />

            <flux:navbar class="-mb-px max-lg:hidden">
                <flux:navbar.item :href="route('home')" :current="request()->routeIs('home')" icon="house" wire:navigate>
                    {{ __('Home') }}
                </flux:navbar.item>

                {{-- @auth
                    <flux:navbar.item :href="route('dashboard')" :current="request()->routeIs('dashboard')" icon="layout-dashboard" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:navbar.item>
                @endauth --}}

                {{-- <flux:dropdown align="center" hover>
                    <flux:button
                        variant="ghost"
                    >
                        {{ __('Categories') }}
                    </flux:button>

                    <flux:popover class="w-[95%] max-w-5xl bg-accent/50! backdrop-blur-sm rounded-2xl! p-2!" hover>
                        <livewire:front.part.categories />
                    </flux:popover>
                </flux:dropdown> --}}

                <flux:navbar.item :href="route('front.category.index')" :current="request()->routeIs('front.category.index')" icon="tags" wire:navigate>
                    Kategori
                </flux:navbar.item>

                <flux:navbar.item :href="route('front.tenant.index')" :current="request()->routeIs('front.tenant.index')" icon="building-library" wire:navigate>
                    Tenant
                </flux:navbar.item>

                {{-- <flux:navbar.item href="#" :current="request()->routeIs('dashboard')" wire:navigate>
                    {{ __('Contact us') }}
                </flux:navbar.item> --}}

            </flux:navbar>

            <flux:spacer />

            {{-- <flux:navbar class="me-1.5 space-x-0.5 rtl:space-x-reverse py-0!">
                <flux:tooltip :content="__('Search')" position="bottom">
                    <flux:navbar.item class="h-10! [&>div>svg]:size-5" icon="magnifying-glass" href="#" :label="__('Search')" />
                </flux:tooltip>
                <flux:tooltip :content="__('Repository')" position="bottom">
                    <flux:navbar.item
                        class="h-10 max-lg:hidden [&>div>svg]:size-5"
                        icon="folder-git-2"
                        href="https://github.com/laravel/livewire-starter-kit"
                        target="_blank"
                        :label="__('Repository')"
                    />
                </flux:tooltip>
                <flux:tooltip :content="__('Documentation')" position="bottom">
                    <flux:navbar.item
                        class="h-10 max-lg:hidden [&>div>svg]:size-5"
                        icon="book-open-text"
                        href="https://laravel.com/docs/starter-kits#livewire"
                        target="_blank"
                        label="Documentation"
                    />
                </flux:tooltip>
            </flux:navbar> --}}

            @auth
            <!-- Desktop User Menu -->
            <flux:dropdown position="top" align="end">
                <flux:profile
                    class="cursor-pointer"
                    :initials="auth()->user()->initials()"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('dashboard')" icon="layout-dashboard" wire:navigate>{{ __('Dashboard') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
            @endauth
        </flux:header>

        <!-- Mobile Menu -->
        <flux:sidebar stashable sticky class="lg:hidden border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="ms-1 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo />
            </a>

            <flux:navlist variant="outline">
                <flux:navlist.group>
                    <flux:navlist.item icon="house" :href="route('home')" :current="request()->routeIs('home')" wire:navigate>
                      {{ __('Home') }}
                    </flux:navlist.item>

                    @auth
                    <flux:navlist.item icon="layout-grid" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                      {{ __('Dashboard') }}
                    </flux:navlist.item>
                    @endauth

                    <flux:navlist.item icon="tags" :href="route('front.category.index')" :current="request()->routeIs('front.category.index')" wire:navigate>
                        Kategori
                    </flux:navlist.item>

                    <flux:navlist.item icon="building-library" :href="route('front.tenant.index')" :current="request()->routeIs('front.tenant.index')" wire:navigate>
                        Tenant
                    </flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>

            <flux:spacer />

            <flux:navlist variant="outline">
                <flux:navlist.item icon="phone" href="#">
                    Hubungi kami
                </flux:navlist.item>
            </flux:navlist>
        </flux:sidebar>

        {{ $slot }}

        @persist('toast')
            <flux:toast />
        @endpersist

        @fluxScripts
    </body>
</html>
