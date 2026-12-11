<x-slot:title>{{ $title }}</x-slot:title>
<x-slot:subheading>{{ $subheading }}</x-slot:subheading>

<section id="content" class="space-y-2 md:space-y-4">
    <flux:heading level="1" size="xl"
        class="flex justify-between sticky top-0 z-10 bg-white/75 backdrop-blur-sm rounded-t-lg">
        <div class="flex items-center gap-3">
            <flux:icon.clipboard-list class="size-12" />

            <div>
                {{ $title }}
                <flux:subheading>{{ $subheading }}</flux:subheading>
            </div>
        </div>
    </flux:heading>

    <flux:separator />

    <div class="flex flex-col md:flex-row gap-5">
        {{-- <aside id="sidebar-tenant-menu" class="w-full md:w-1/4 2xl:w-1/5">
            <div class="space-y-0 border border-slate-200 rounded-xl divide-y divide-slate-200">
                <flux:heading class="flex items-center gap-2 p-4">
                    <flux:icon.funnel /> Filter
                </flux:heading>

                <flux:accordion class="[&>ui-disclosure]:pb-0 space-y-0!" transition>
                    <flux:accordion.item class="space-y-0" expanded>
                        <flux:accordion.content
                            class="overflow-y-auto min-h-40 max-h-80 bg-gray-100/50 p-4 pt-4.5 inset-shadow-sm">
                            <flux:checkbox.group wire:model.live="selectedCategories" class="space-y-2">
                                @foreach ($this->categories as $category)
                                    <flux:checkbox value="{{ $category->id }}" label="{{ $category->name }}"
                                        key="{{ $category->id }}" />
                                @endforeach
                            </flux:checkbox.group>
                        </flux:accordion.content>
                    </flux:accordion.item>
                </flux:accordion>
            </div>
        </aside> --}}

        <div class="flex-1 min-w-0">
            <flux:card class="p-0!">
                <div class="flex items-center justify-between px-3 py-2">
                    <flux:heading level="2" size="lg">Tenant Menu</flux:heading>
                    <div class="flex gap-7">
                        <flux:input class=" w-1/3" wire:model.live="search" icon="magnifying-glass"
                            placeholder="Cari menu..." />
                        <flux:button icon="plus" variant="primary"
                            :href="route('tenant.menu.create.global')">
                            Tambah Menu
                        </flux:button>
                    </div>
                </div>

                <flux:table
                    class="**:[&>th:first-child]:ps-2! **:[&>th:last-child]:pe-2! **:[&>td:first-child]:ps-2! **:[&>td:last-child]:pe-2!"
                    :paginate="$menus">
                    <flux:table.columns sticky class="bg-accent/25">
                        <flux:table.column>#</flux:table.column>
                        <flux:table.column sortable :sorted="$sortBy === 'name'" :direction="$sortDirection"
                            wire:click="sort('name')">Name</flux:table.column>
                        <flux:table.column>Tenant</flux:table.column>
                        <flux:table.column>Category
                            <flux:dropdown align="start" class="ml-3">
                                @empty($selectedCategories)
                                    <flux:button variant="ghost" size="xs" icon="funnel" icon:variant="outline" class="-ml-2" />
                                @else
                                    <flux:button variant="ghost" size="xs" icon="funnel" color="blue" class="-ml-2" />
                                @endempty
                                <flux:menu class="min-w-48 p-3">
                                    <div class="text-xs font-semibold text-zinc-500 mb-2">Filter Category</div>
                                    <flux:checkbox.group wire:model.live="selectedCategories" class="space-y-2">
                                        @foreach ($this->categories as $category)
                                            <flux:checkbox value="{{ $category->id }}" label="{{ $category->name }}"
                                                key="filter-{{ $category->id }}" />
                                        @endforeach
                                    </flux:checkbox.group>
                                    @if (!empty($selectedCategories))
                                        <flux:separator class="my-2" />
                                        <flux:button size="xs" variant="ghost"
                                            wire:click="$set('selectedCategories', [])" class="w-full text-red-500">
                                            Reset Filter
                                        </flux:button>
                                    @endif
                                </flux:menu>
                            </flux:dropdown>
                        </flux:table.column>
                        <flux:table.column sortable :sorted="$sortBy === 'price'" :direction="$sortDirection"
                            wire:click="sort('price')">Amount</flux:table.column>
                        <flux:table.column>Status</flux:table.column>
                        <flux:table.column></flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>
                        @foreach ($this->menus as $key => $menu)
                            <flux:table.row :key="$menu->id">
                                <flux:table.cell sticky class="bg-white dark:bg-zinc-900">
                                    {{ $this->menus->firstItem() + $key }}
                                </flux:table.cell>
                                <flux:table.cell class="flex items-center gap-3">

                                    @php
                                        $image = $menu->getMedia('images')->first(function ($media) {
                                            return $media->getCustomProperty('is_enable', true);
                                        });

                                        $imageUrl = $image ? $image->getUrl() : asset('storage/' . $menu->thumbnail);
                                    @endphp

                                    <flux:avatar size="xs" src="{{ $imageUrl }}" />
                                    <div>
                                        {{ $menu->name }}
                                        <div class="text-xs text-gray-500">{{ $menu->slug }}</div>
                                    </div>
                                </flux:table.cell>
                                <flux:table.cell>{{ $menu->tenant?->name }}</flux:table.cell>
                                <flux:table.cell>{{ $menu->category?->name }}</flux:table.cell>
                                <flux:table.cell variant="strong">Rp
                                    {{ number_format($menu->price ?? 0, 0, ',', '.') }}</flux:table.cell>
                                <flux:table.cell>
                                    <flux:badge color="{{ $menu->is_available ? 'green' : 'red' }}" size="sm"
                                        inset="top bottom">{{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                                    </flux:badge>
                                </flux:table.cell>
                                <flux:table.cell>
                                    <flux:button.group>
                                        <flux:dropdown align="end">
                                            <flux:button size="sm" icon="ellipsis-vertical" icon:variant="outline">
                                            </flux:button>

                                            <flux:navmenu>
                                                <flux:navmenu.item icon="pencil" icon:variant="outline" tooltip="Edit"
                                                    :href="route('tenant.menu.edit', ['tenant' => $menu->tenant, 'menu' => $menu])">
                                                    Edit</flux:navmenu.item>
                                                <flux:navmenu.item icon="trash" variant="danger"
                                                    wire:click="confirmDelete({{ $menu->id }})">Delete
                                                </flux:navmenu.item>

                                                {{-- @hasanyrole('superadmin|admin')
                                                    <flux:navmenu.item icon="pencil" icon:variant="outline" tooltip="Edit"
                                                        wire:click="edit('{{ $tenant->slug }}')">Edit</flux:navmenu.item>
                                                    <flux:navmenu.item icon="trash" variant="danger"
                                                        wire:click="confirmDelete('{{ $tenant->slug }}')">Delete
                                                    </flux:navmenu.item>
                                                @endhasanyrole --}}
                                            </flux:navmenu>
                                        </flux:dropdown>
                                    </flux:button.group>
                                </flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            </flux:card>
        </div>

    </div>

    <flux:modal name="delete-menu" class="min-w-88" x-on:close="$wire.menu_id=null">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Hapus menu {{ $DataMenuToDelete?->name }}?</flux:heading>
                <flux:text class="mt-2">
                    Anda akan menghapus menu {{ $DataMenuToDelete?->name }}. <br>
                    Tindakan ini tidak dapat dibatalkan.
                </flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">Cancel</flux:button>
                </flux:modal.close>
                <flux:button type="submit" :loading="true" wire:click="delete()" variant="danger">Delete Menu
                </flux:button>
            </div>
        </div>
    </flux:modal>
</section>
