<x-slot:title>Promo {{ $promotion->title }}</x-slot:title>
<x-slot:subheading>{{ $subheading }}</x-slot:subheading>

<section id="content" class="space-y-6">
    <div class="flex items-center justify-between">
        <flux:heading level="1" size="xl">
            <div class="flex gap-1 items-start">
                {{ $title }}
                <flux:badge class="self-center" size="sm" color="{{ $promotion->is_active ? 'green' : 'red' }}"
                    icon="{{ $promotion->is_active ? 'check' : 'x-mark' }}">
                    {{ $promotion->is_active ? 'Aktif' : 'Non-Aktif' }}
                </flux:badge>
            </div>
            <flux:subheading>{{ $subheading }}</flux:subheading>
        </flux:heading>

        <flux:button.group>
            <flux:button :href="route('promotion.index')" icon="arrow-left">
                Kembali
            </flux:button>

            <flux:dropdown>
                <flux:button icon="ellipsis-vertical" />

                <flux:menu>
                    <flux:menu.item icon="pencil" icon:variant="outline" :href="route('promotion.edit', $promotion)">
                        Edit</flux:menu.item>
                    {{-- <flux:separator />
                    <flux:menu.item variant="danger" icon="trash" icon:variant="outline" wire:click="delete">Hapus</flux:menu.item> --}}
                </flux:menu>
            </flux:dropdown>
        </flux:button.group>

    </div>

    <flux:separator />

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1">
            <flux:card class="overflow-hidden p-0!">
                <img src="{{ $promotion->image }}" alt="image promotion"
                    class="w-full h-auto object-cover aspect-video md:aspect-square shadow">
            </flux:card>
        </div>

        <div class="md:col-span-2 space-y-4">
            <flux:card class="p-4!">
                <div class="space-y-3">
                    <flux:heading level="2" size="lg" class="font-semibold">Informasi Promosi</flux:heading>

                    <flux:separator />

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4 divide-y divide-slate-200">
                        <flux:field>
                            <flux:label>Nama Promosi</flux:label>
                            <flux:text class="font-semibold text-slate-900">{{ $promotion->title }}</flux:text>
                        </flux:field>

                        <flux:field>
                            <flux:label>Kategori</flux:label>
                            <flux:text>{{ $category->name ?? '-' }}</flux:text>
                        </flux:field>

                        <flux:field>
                            <flux:label>Tipe Promo</flux:label>
                            <flux:text>{{ str($promotion->promo_type)->headline() }}</flux:text>
                        </flux:field>

                        <flux:field>
                            <flux:label>Nilai Promo</flux:label>
                            <flux:text class="text-lg font-bold text-blue-600">
                                {{ $promotion->promo_type === 'percentage' ? $promotion->value . '%' : 'Rp ' . number_format($promotion->value, 0, ',', '.') }}
                            </flux:text>
                        </flux:field>

                        <flux:field class="sm:col-span-2">
                            <flux:label>Periode Berlaku</flux:label>
                            <div class="flex items-center gap-2">
                                <flux:icon.calendar variant="mini" class="text-slate-400" />
                                <flux:text class="font-medium">
                                    {{ $promotion->start_date->format('d M Y') }} —
                                    {{ $promotion->end_date->format('d M Y') }}
                                </flux:text>
                            </div>
                        </flux:field>
                    </div>
                </div>
            </flux:card>

            <flux:card class="px-4! py-2!">
                <flux:label class="block mb-2">Deskripsi</flux:label>
                <flux:text>
                    {{ $promotion->description }}
                </flux:text>
            </flux:card>
        </div>
    </div>

    <flux:card class="p-4! space-y-4">
        <div>
            <flux:heading level="2" size="lg">
                Target Promosi
                @if (!$promotion->promotionMenus()->where('promoable_type', 'promo_toko')->exists())
                    <flux:subheading>Tentukan ke mana promosi ini akan diterapkan.</flux:subheading>
                @else
                    {{-- {{ dd() }} --}}
                    <flux:subheading>Promo milik Tenant
                        {{ $promotion->promotionMenus()->where('promoable_type', 'promo_toko')->first()->promoable?->name }}.
                    </flux:subheading>
                @endif
            </flux:heading>
        </div>

        <flux:separator />

        @if (!$promotion->promotionMenus()->where('promoable_type', 'promo_toko')->exists())
            <form wire:submit="save" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-start">
                <div class="md:col-span-2">
                    <flux:select wire:model.live="target_type" label="Terapkan Ke" class="flex-1" required>
                        <flux:select.option value="App\Models\Category">Kategori</flux:select.option>
                        <flux:select.option value="App\Models\Tenant">Tenant</flux:select.option>
                        <flux:select.option value="App\Models\TenantMenu">Menu Spesifik</flux:select.option>
                    </flux:select>
                </div>

                <div class="md:col-span-2">
                    <flux:select wire:model.live="target_id" label="Pilih Item" class="flex-1" required>
                        <flux:select.option value="">Pilih Item</flux:select.option>
                        @foreach ($this->options as $option)
                            <flux:select.option value="{{ $option->id }}">{{ $option->name }}</flux:select.option>
                        @endforeach
                    </flux:select>
                </div>

                <div class="h-full flex flex-col justify-end">
                    <flux:button variant="primary" icon="plus" type="submit" class="w-full">
                        Tambah Target
                    </flux:button>
                </div>
            </form>
        @endif

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Tipe</flux:table.column>
                <flux:table.column>Nama Target</flux:table.column>
                <flux:table.column align="end"></flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($promotion->promotionMenus as $menu)
                    <flux:table.row :key="$menu->id">
                        <flux:table.cell>
                            {{ class_basename($menu->promoable_type) }}
                        </flux:table.cell>
                        <flux:table.cell class="font-medium">
                            {{ $menu->promoable->name ?? 'Data Terhapus' }}
                        </flux:table.cell>
                        @if ($menu->promoable_type != 'promo_toko')
                            <flux:table.cell align="end">
                                <flux:button variant="ghost" size="sm" icon="trash" icon:variant="outline"
                                    wire:click="removeTarget({{ $menu->id }})" />
                            </flux:table.cell>
                        @endif
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="100%" class="text-center">
                            <flux:heading>Tidak ada menu dengan promosi</flux:heading>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</section>
