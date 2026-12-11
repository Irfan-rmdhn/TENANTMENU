<div class="flex items-start max-md:flex-col">
    <div class="me-10 w-full pb-4 md:w-[220px]">
        <flux:navlist>
            <flux:navlist.item :href="route('master.index', ['module' => 'tenant'])" wire:navigate>{{ __('Tenant') }}
            </flux:navlist.item>
            <flux:navlist.item :href="route('master.index', ['module' => 'menu'])" wire:navigate>{{ __('Menu') }}
            </flux:navlist.item>
            <flux:navlist.item :href="route('master.index', ['module' => 'promotion'])" wire:navigate>
                {{ __('Promotion') }}</flux:navlist.item>
        </flux:navlist>
    </div>

    <flux:separator class="md:hidden" />

    <div class="flex-1 self-stretch max-md:pt-6">
        <div class="flex justify-between">
            <div>
                <flux:heading>{{ $heading ?? '' }}</flux:heading>
                <flux:subheading>{{ $subheading ?? '' }}</flux:subheading>
            </div>
            <flux:modal.trigger name="simpan-category">
                <flux:button icon="plus" variant="primary">
                    Tambah Kategori
                </flux:button>
            </flux:modal.trigger>
        </div>
        <div class="mt-5 w-full">
            {{ $slot }}
        </div>
    </div>
</div>
