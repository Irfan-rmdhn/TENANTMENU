<x-slot:title>{{ $title }}</x-slot:title>
<x-slot:subheading>{{ $subheading }}</x-slot:subheading>

<section id="content" class="space-y-2 md:space-y-4">
    <flux:heading level="1" size="xl" class="flex flex-col md:flex-row justify-between gap-3 sticky top-0 z-10 bg-white/75 backdrop-blur-sm rounded-t-lg">
        <div class="shrink-0 flex items-center gap-3">
            <flux:icon.clipboard-list class="size-12" />

            <div>
                {{ $title }}
                <flux:subheading>{{ $subheading }}</flux:subheading>
            </div>
        </div>

        <div class="flex justify-between md:justify-end w-full items-center gap-3">
            <flux:dropdown>
                <flux:button><flux:icon.arrow-down-up />Sort by</flux:button>
                <flux:menu>
                    <flux:menu.radio.group wire:model.live="sortBy">
                        <flux:menu.radio value="name" checked>Name</flux:menu.radio>
                        <flux:menu.radio value="date">Date</flux:menu.radio>
                    </flux:menu.radio.group>
                </flux:menu>
            </flux:dropdown>

            <flux:tabs variant="segmented" wire:model.live="layout">
                <flux:tab icon="layout-grid" name="board">Board</flux:tab>
                <flux:tab icon="layout-list" name="list">List</flux:tab>
            </flux:tabs>
        </div>

    </flux:heading>

    <flux:separator />

    <div class="flex flex-col md:flex-row gap-5">
        <section class="w-full space-y-4">
            <flux:input wire:model.live.debounce.2s="search" icon="magnifying-glass" placeholder="Cari menu..." />

            <div @class(["grid grid-cols-1 gap-6", "md:grid-cols-2 2xl:grid-cols-3" => $layout == 'board'])>
                @forelse ($this->menus as $menu)
                @php($uniqid = uniqid())
                <flux:card wire:key="board-{{ $uniqid }}"
                    @class([
                        "w-full flex gap-2 p-0!",
                        "flex-col" => $layout === 'board',
                        "flex-row" => $layout === 'list',
                    ])>

                    <div class="overflow-hidden shrink-0">
                        <livewire:tenant.part.tenant-menu-card :$menu wire:key="board-{{ $uniqid }}" :$layout variant="hero" />
                    </div>

                    <div class="flex flex-col grow gap-2">
                        <div @class(["px-2", "pt-3" => $layout === 'list'])>
                            <flux:heading class="text-xl uppercase">{{ $menu->name }}</flux:heading>

                            <p class="font-normal leading-tight"> {{ str($menu->description)->limit(100) }} </p>
                        </div>

                        @auth
                        <div class="px-2">
                            <flux:table>
                                <flux:table.rows class="**:py-2!">
                                    <flux:table.row>
                                        <flux:table.cell class="font-semibold">Tenant</flux:table.cell>
                                        <flux:table.cell>: {{ $menu->tenant->name }}</flux:table.cell>
                                    </flux:table.row>
                                    <flux:table.row>
                                        <flux:table.cell class="font-semibold">Category</flux:table.cell>
                                        <flux:table.cell>: {{ $menu->category?->name ?? '-' }}</flux:table.cell>
                                    </flux:table.row>
                                    <flux:table.row>
                                        <flux:table.cell class="font-semibold">Tags</flux:table.cell>
                                        <flux:table.cell> : {{ $menu->tags->implode('name', ', ') }} </flux:table.cell>
                                    </flux:table.row>
                                    <flux:table.row>
                                        <flux:table.cell class="font-semibold">Status</flux:table.cell>
                                        <flux:table.cell> : {{ $menu->is_available ? 'Tersedia' : 'Tidak tersedia'}} </flux:table.cell>
                                    </flux:table.row>
                                    <flux:table.row>
                                        <flux:table.cell class="font-semibold">Dilihat</flux:table.cell>
                                        <flux:table.cell> : {{ ribuan($menu->hit) }} </flux:table.cell>
                                    </flux:table.row>
                                    <flux:table.row>
                                        <flux:table.cell class="font-semibold">Rating</flux:table.cell>
                                        @php($ratings = ratingStar($menu->rating))
                                        <flux:table.cell>
                                            <div class="flex items-center gap-0">
                                                :
                                                @for($i = 0; $i < $ratings['full']; $i++)
                                                    <flux:icon.star class="size-8 text-yellow-500 fill-yellow-500" />
                                                @endfor

                                                @for($i = 0; $i < $ratings['half']; $i++)
                                                    <flux:icon.star-half class="size-8 text-yellow-500 fill-yellow-500" />
                                                @endfor
                                                ({{ number_format($menu->rating, 1) }})
                                            </div>
                                        </flux:table.cell>
                                    </flux:table.row>
                                </flux:table.rows>
                            </flux:table>
                        </div>
                        @endauth

                        {{-- <flux:spacer />

                        <flux:button.group class="p-2!">
                            <flux:button variant="primary" color="yellow" class="w-full"
                                :href="route('tenant.menu.edit', ['tenant' => $menu->tenant, 'menu' => $menu])">Edit
                            </flux:button>

                            <flux:button variant="primary" wire:click="confirmDelete({{ $menu->id }})"
                                color="red" class="w-full">Hapus</flux:button>
                        </flux:button.group> --}}
                    </div>

                </flux:card>
                @empty
                @endforelse
            </div>
        </section>

        <aside id="sidebar-tenant-menu" class="w-full md:w-1/4 2xl:w-1/5 md:order-first">
            <div class="space-y-0 border border-slate-200 rounded-xl divide-y divide-slate-200">
                <flux:heading class="flex items-center gap-2 p-4">
                    <flux:icon.funnel /> Filter
                </flux:heading>

                <flux:accordion class="[&>ui-disclosure]:pb-0 space-y-0!" transition>
                    <flux:accordion.item class="space-y-0" expanded>
                        <flux:accordion.heading class="p-4 drop-shadow-sm">Category</flux:accordion.heading>

                        <flux:accordion.content class="overflow-y-auto min-h-40 max-h-80 bg-gray-100/50 p-4 pt-4.5 inset-shadow-sm">
                            <flux:checkbox.group wire:model.live="selectedCategories" class="space-y-2">
                                @foreach ($this->categories as $category)
                                    <flux:checkbox value="{{ $category->id }}" label="{{ $category->name }} ({{ $category->menus_count }})" key="{{ $category->id }}" />
                                @endforeach
                            </flux:checkbox.group>
                        </flux:accordion.content>
                    </flux:accordion.item>

                    <flux:accordion.item class="space-y-0" expanded>
                        <flux:accordion.heading class="px-4 pb-4 drop-shadow-sm">Tenant</flux:accordion.heading>

                        <flux:accordion.content class="overflow-y-auto min-h-40 max-h-80 bg-gray-100/50 p-4 pt-4.5 inset-shadow-sm">
                            <flux:checkbox.group wire:model.live="selectedTenants" class="space-y-2">
                                @foreach ($this->tenants as $tenant)
                                    <flux:checkbox value="{{ $tenant->id }}" label="{{ $tenant->name }}" key="{{ $tenant->id }}" />
                                @endforeach
                            </flux:checkbox.group>
                            <flux:pagination :paginator="$this->tenants" class="mt-4" />
                        </flux:accordion.content>
                    </flux:accordion.item>
                </flux:accordion>
            </div>
        </aside>
    </div>

    <flux:pagination :paginator="$this->menus" />
</section>
