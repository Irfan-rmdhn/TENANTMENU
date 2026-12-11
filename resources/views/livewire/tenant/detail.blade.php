<x-slot:title>{{ $title }}</x-slot:title>
<x-slot:subheading>{{ $subheading }}</x-slot:subheading>

<section id="content" class="space-y-2 md:space-y-4">
    <div class="flex justify-between items-center">
        <flux:heading level="1" size="xl">
            {{ $title }}
            <flux:subheading>{{ $subheading }}</flux:subheading>
        </flux:heading>
        <flux:button icon="arrow-left" variant="primary" :href="route('tenant.index')">Kembali</flux:button>
    </div>

    <flux:separator />

    <flux:card size="sm">

        <div class="flex flex-col md:flex-row gap-3 space-y-3">
            <div class="w-full md:w-1/4 space-y-3">
                <x-carousel aspect="aspect-video" class="rounded-lg overflow-hidden">
                    <x-carousel.item>
                        <img src="{{ $tenant->logo }}" alt="{{ $tenant->name }}" class="w-full">
                    </x-carousel.item>
                </x-carousel>

                <flux:input label="Nama Tenant" readonly value="{{ $tenant->name }}" />
                <flux:input label="Kategori" readonly value="{{ $tenant->category->name }}" />
                <flux:input label="Nomor WhatsApp" readonly value="{{ $tenant->whatsapp_number }}" />
                <flux:input label="Is Active" readonly value="{{ $tenant->is_active ? 'Ya' : 'Tidak' }}" />
                <flux:textarea label="Deskripsi" readonly>{{ $tenant->description }}</flux:textarea>
            </div>

            <flux:separator variant="subtle" vertical />

            <div class="w-full md:w-3/4">
                <flux:tab.group>
                    <flux:tabs wire:model.live="tab" variant="segmented" class="w-full" scrollable scrollable:fade>
                        <flux:tab name="menu">Menu</flux:tab>
                        <flux:tab name="promosi">Promosi</flux:tab>
                        <flux:tab name="statistik">Statistik</flux:tab>
                    </flux:tabs>

                    <flux:tab.panel name="menu" class="pt-3 space-y-4">

                        <div class="flex flex-col md:flex-row gap-3 justify-between items-center">
                            <flux:heading level="4" size="xl">
                                Daftar Menu
                                <flux:subheading>Beragam menu yang ditawarkan oleh <b>{{ $tenant->name }}</b>.
                                </flux:subheading>
                            </flux:heading>

                            <flux:button icon="plus" variant="primary" color="blue"
                                :href="route('tenant.menu.create', $tenant)">
                                Tambah Menu
                            </flux:button>
                        </div>

                        <flux:separator />

                        <div class="grid grid-cols-1 md:grid-cols-2 2xl:grid-cols-3 gap-6">
                            @foreach ($this->menus as $menu)
                                <div class="flex flex-col gap-2 p-2 border border-gray-200 rounded-lg relative"
                                    wire:key="{{ $menu->id }}">
                                    <livewire:front::parts.menu-card-grid :menu="$menu" :key="$menu->id"
                                        variant="hero" lazy />

                                    <flux:button.group class="w-full!">
                                        <flux:button wire:click="showMenu({{ $menu->id }})" class="w-full"
                                            :variant="$menu->is_available ? 'primary' : 'filled'" color="green"
                                            :icon="$menu->is_available ? 'square-check-big' : 'square'">
                                            {{ $menu->is_available ? 'Tampil' : 'Tidak Tampil' }}
                                        </flux:button>
                                        <flux:button
                                            :href="route('tenant.menu.edit', ['tenant' => $tenant, 'menu' => $menu])"
                                            class="w-full" variant="primary" color="orange" icon="pencil"
                                            icon:variant="outline">Edit
                                        </flux:button>
                                        <flux:button wire:click="confirmDelete({{ $menu->id }})" class="w-full"
                                            variant="danger" icon="trash" icon:variant="outline">Hapus</flux:button>
                                    </flux:button.group>
                                </div>
                            @endforeach
                        </div>

                        <flux:pagination :paginator="$this->menus" />
                    </flux:tab.panel>

                    <flux:tab.panel name="promosi" class="pt-3 space-y-4">
                        <div class="flex flex-col md:flex-row gap-3 justify-between items-center">
                            <flux:heading level="4" size="xl">
                                Daftar promo
                                <flux:subheading>Beragam promo yang ditawarkan oleh <b>{{ $tenant->name }}</b>.
                                </flux:subheading>
                            </flux:heading>

                            <flux:button icon="plus" variant="primary" wire:click="createPromotion">
                                Tambah Promo
                            </flux:button>
                        </div>

                        <flux:separator />

                        <flux:table :paginate="$this->promotions"
                            class="**:[&>th:first-child]:ps-2! **:[&>th:last-child]:pe-2! **:[&>td:first-child]:ps-2! **:[&>td:last-child]:pe-2!">
                            <flux:table.columns class="bg-accent/25 w-full">
                                <flux:table.column>Status</flux:table.column>
                                <flux:table.column>Banner</flux:table.column>
                                <flux:table.column>Judul</flux:table.column>
                                <flux:table.column>Nominal</flux:table.column>
                                <flux:table.column>Periode</flux:table.column>
                                <flux:table.column></flux:table.column>
                            </flux:table.columns>

                            <flux:table.rows>
                                @forelse ($this->promotions as $item)
                                    @php
                                        $firstTenant = $item->tenants->first();
                                    @endphp
                                    <flux:table.row :key="$item->id">
                                        <flux:table.cell>
                                            <flux:switch wire:click="togglePromotionStatus({{ $item->id }})"
                                                :checked="$item->is_active" class="data-checked:bg-green-600" />
                                        </flux:table.cell>

                                        <flux:table.cell>
                                            <img src="{{ $item->getFirstMediaUrl('image') }}"
                                                class="size-12 rounded-lg object-cover bg-zinc-100">
                                        </flux:table.cell>

                                        <flux:table.cell class="font-medium">
                                            <div class="flex flex-col">
                                                <a href="{{ route('promotion.detail', ['promotion' => $item->slug, 'tenant' => $firstTenant?->slug]) }}"
                                                    class="hover:underline font-semibold leading-tight">
                                                    {{ $item->title }}
                                                </a>
                                            </div>
                                        </flux:table.cell>

                                        <flux:table.cell>
                                            {{ $item->promo_type === 'percentage' ? $item->value . '%' : 'Rp ' . number_format($item->value, 0, ',', '.') }}
                                        </flux:table.cell>

                                        <flux:table.cell class="text-xs">
                                            {{ $item->start_date->format('d M Y') }} - {{ $item->end_date->format('d M Y') }}
                                        </flux:table.cell>

                                        <flux:table.cell align="end">
                                            <div class="flex justify-end">
                                                <flux:button.group>
                                                    <flux:button size="sm" icon="pencil-square"
                                                        wire:click="editPromotion({{ $item->id }})" />

                                                    <flux:button size="sm" color="red" icon="trash"
                                                        wire:click="deletePromotion({{ $item->id }})"
                                                        wire:confirm="Apakah Anda yakin ingin menghapus promosi ini?" />
                                                </flux:button.group>
                                            </div>
                                        </flux:table.cell>
                                    </flux:table.row>
                                @empty
                                    <flux:table.row>
                                        <flux:table.cell colspan="6" class="text-center py-10 text-slate-400">
                                            Belum ada data promosi.
                                        </flux:table.cell>
                                    </flux:table.row>
                                @endforelse
                            </flux:table.rows>
                        </flux:table>

                    </flux:tab.panel>

                    <flux:tab.panel name="statistik" class="pt-3">
                        <livewire:tenant.statistic :$tenant lazy />
                    </flux:tab.panel>
                </flux:tab.group>
            </div>
        </div>

    </flux:card>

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
                <flux:button type="submit" :loading="true" wire:click="delete()" variant="danger">Delete
                    Menu
                </flux:button>
            </div>
        </div>
    </flux:modal>

</section>
