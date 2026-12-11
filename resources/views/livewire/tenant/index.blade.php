<x-slot:title>{{ $title }}</x-slot:title>
<x-slot:subheading>{{ $subheading }}</x-slot:subheading>

<section id="content" class="space-y-2 md:space-y-4">
    <flux:heading level="1" size="xl">
        {{ $title }}
        <flux:subheading>{{ $subheading }}</flux:subheading>
    </flux:heading>

    <flux:separator />

    <flux:card class="p-0!">
        <div class="flex items-center justify-between px-3 py-2">
            <flux:heading level="2" size="lg">Tenant</flux:heading>
            @can('create-tenant')
                <flux:modal.trigger name="new-tenant">
                    <flux:button icon="plus" variant="primary">
                        Tambah Tenant
                    </flux:button>
                </flux:modal.trigger>
            @endcan
        </div>

        <flux:table :paginate="$this->rows"
            class="**:[&>th:first-child]:ps-2! **:[&>th:last-child]:pe-2! **:[&>td:first-child]:ps-2! **:[&>td:last-child]:pe-2!">
            <flux:table.columns sticky class="bg-accent/25">
                <flux:table.column class="w-16" align="center">#</flux:table.column>
                <flux:table.column sortable :sorted="$sortBy === 'name'" :direction="$sortDirection"
                    wire:click="sort('name')">Nama</flux:table.column>
                <flux:table.column align="center">Jml Menu</flux:table.column>
                <flux:table.column>Telepon</flux:table.column>
                <flux:table.column>Kategori</flux:table.column>
                {{-- <flux:table.column>Deskripsi</flux:table.column> --}}
                <flux:table.column class="w-16"></flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($this->rows as $row => $tenant)
                    <flux:table.row>
                        <flux:table.cell align="center">{{ $this->rows->firstItem() + $row }}</flux:table.cell>
                        <flux:table.cell class="flex items-center gap-3">
                            <flux:avatar size="xs" src="{{ $tenant->photo }}" />
                            <div>
                                {{ $tenant->name }}
                                <div class="text-xs text-gray-500">{{ $tenant->slug }}</div>
                            </div>
                        </flux:table.cell>
                        <flux:table.cell align="center">{{ $tenant->menus_count }}</flux:table.cell>
                        <flux:table.cell>{{ $tenant->whatsapp_number }}</flux:table.cell>
                        <flux:table.cell>
                            {{-- <div class="flex flex-wrap gap-1">
                                @foreach ($tenant->tags as $tag)
                                    <flux:badge size="sm" color="{{ randomColor() }}">{{ $tag->name }}</flux:badge>
                                @endforeach
                            </div> --}}
                            {{ $tenant->category->name }}
                        </flux:table.cell>
                        {{-- <flux:table.cell>{{ Str::limit($tenant->description, 50) }}</flux:table.cell> --}}
                        <flux:table.cell align="end">
                            <flux:button.group>
                                <flux:button size="sm" icon="folder-open" icon:variant="outline" tooltip="Detail"
                                    :href="route('tenant.detail', $tenant->slug)"></flux:button>
                                <flux:dropdown align="end">
                                    <flux:button size="sm" icon="ellipsis-vertical" icon:variant="outline"></flux:button>

                                    <flux:navmenu>
                                        @if($tenant->latest_qr)
                                            <flux:navmenu.item icon="qr-code" icon:variant="outline" tooltip="Show QR Code" x-on:click="$flux.modal('qr-code-tenant-{{ $tenant->id }}').show()">QR Code</flux:navmenu.item>
                                        @endif
                                        @hasanyrole('superadmin|admin')
                                            <Flux:separator />
                                            <flux:navmenu.item icon="pencil" icon:variant="outline" tooltip="Edit" wire:click="edit('{{ $tenant->slug }}')">Edit</flux:navmenu.item>
                                            <flux:navmenu.item icon="trash" variant="danger" wire:click="confirmDelete('{{ $tenant->slug }}')">Delete</flux:navmenu.item>
                                        @endhasanyrole
                                    </flux:navmenu>
                                </flux:dropdown>

                            {{-- <flux:button.group>
                                <flux:button size="sm" icon="qr-code" icon:variant="outline" tooltip="Show QR Code"
                                    x-on:click="$flux.modal('qr-code-tenant-{{ $tenant->id }}').show()"></flux:button>
                                @hasanyrole('superadmin|admin')
                                    <flux:button wire:click="edit('{{ $tenant->slug }}')" variant="primary" color="yellow"
                                        size="sm" icon="pencil" icon:variant="outline" tooltip="Edit"></flux:button>
                                    <flux:button wire:click="confirmDelete('{{ $tenant->slug }}')" variant="danger"
                                        size="sm" icon="trash" icon:variant="outline" tooltip="Hapus" wire:target="confirmDelete({{ $tenant->id }})"></flux:button>
                                @endhasanyrole --}}
                            </flux:button.group>
                            <flux:modal name="qr-code-tenant-{{ $tenant->id }}" class="w-[90%] max-h-screen">
                                <img src="{{ asset($tenant->latest_qr?->path) }}" alt="qrCode" class="w-full h-full object-cover">
                            </flux:modal>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="100%" class="text-center">Tidak ada data</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    {{-- <flux:modal name="qr-code-tenant" class="w-20">
        <img src="{{ $qr_code_tenant }}" alt="qrCode" class="w-full h-full object-cover">
    </flux:modal> --}}

    @livewire('tenant.tenant-form')

    <flux:modal name="delete-tenant" class="min-w-88" x-on:close="$wire.tenant_id=null">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Hapus {{ $tenantToDelete?->name }}?</flux:heading>
                <flux:text class="mt-2">
                    Anda akan menghapus {{$tenantToDelete?->name}}. <br>
                    Tindakan ini tidak dapat dibatalkan.
                </flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">Cancel</flux:button>
                </flux:modal.close>
                <flux:button type="submit" wire:click="delete()" variant="danger">Delete Tenant</flux:button>
            </div>
        </div>
    </flux:modal>
</section>
