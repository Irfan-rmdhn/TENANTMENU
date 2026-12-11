<x-slot:title>{{ $title }}</x-slot:title>
<x-slot:subheading>{{ $subheading }}</x-slot:subheading>

<section id="content" class="space-y-4">
    <div class="flex items-center justify-between">
        <flux:heading level="1" size="xl">
            {{ $title }}
            <flux:subheading>{{ $subheading }}</flux:subheading>
        </flux:heading>

        <flux:button icon="plus" variant="primary" href="{{ route('promotion.form') }}">
            Tambah Promotion
        </flux:button>
    </div>

    <flux:separator />

    <flux:card class="p-0!">
        <flux:table :paginate="$this->promotions" class="**:[&>th:first-child]:ps-2! **:[&>th:last-child]:pe-2! **:[&>td:first-child]:ps-2! **:[&>td:last-child]:pe-2!">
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
                    <flux:table.row :key="$item->id">
                        <flux:table.cell>
                            <flux:switch wire:model.live="row_status.{{ $item->id }}" :checked="$row_status[$item->id] ? true : false" class="data-checked:bg-green-600" />
                        </flux:table.cell>

                        <flux:table.cell>
                            <livewire:promotion.image-modal :promotion="$item" />
                        </flux:table.cell>

                        <flux:table.cell class="font-medium">
                            <a href="{{ route('promotion.detail', $item) }}" class="hover:underline font-semibold">
                                {{ $item->title }}
                            </a>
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
                                        href="{{ route('promotion.edit', $item) }}" />

                                    <flux:button size="sm" color="red" icon="trash"
                                        wire:click="delete({{ $item->id }})"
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
    </flux:card>
</section>
