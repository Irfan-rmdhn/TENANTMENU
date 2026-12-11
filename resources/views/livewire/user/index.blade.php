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
            <flux:heading level="2" size="lg">User</flux:heading>
            <div class="flex gap-2">
                <flux:input wire:model.live="search" icon="magnifying-glass" placeholder="Search users" />
                @hasanyrole('superadmin|admin')
                    <flux:button wire:click="$dispatch('create-user')" icon="plus" variant="primary">
                        Tambah User
                    </flux:button>
                @endhasanyrole
            </div>
        </div>

        <flux:table :paginate="$this->users" class="**:[&>th:first-child]:ps-2! **:[&>th:last-child]:pe-2! **:[&>td:first-child]:ps-2! **:[&>td:last-child]:pe-2!">
            <flux:table.columns sticky class="bg-accent/25">
                <flux:table.column class="w-16" align="center">#</flux:table.column>
                <flux:table.column>Nama</flux:table.column>
                <flux:table.column>Email</flux:table.column>
                <flux:table.column>Role</flux:table.column>
                <flux:table.column>Verified Email</flux:table.column>
                @hasanyrole('superadmin|admin')
                    <flux:table.column class="w-16"></flux:table.column>
                @endhasanyrole
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($this->users as $key => $user)
                    <flux:table.row :key="$user->id">
                        <flux:table.cell align="center">{{ $this->users->firstItem() + $key }}</flux:table.cell>
                        <flux:table.cell>{{ $user->name }}</flux:table.cell>
                        <flux:table.cell>{{ $user->email }}</flux:table.cell>
                        <flux:table.cell>{{ ucwords($user->getRoleNames()->first()) }}</flux:table.cell>
                        <flux:table.cell>
                            @if ($user->email_verified_at)
                                <flux:badge size="sm" color="green" icon="square-check-big">Verified</flux:badge>
                            @else
                                <flux:badge size="sm" color="yellow" icon="square-x">Not Verified</flux:badge>
                            @endif
                        </flux:table.cell>
                        @hasanyrole('superadmin|admin')
                            <flux:table.cell align="end">
                                <flux:button.group>
                                    {{-- <flux:button size="sm" icon="folder-open" icon:variant="outline" tooltip="Detail"
                                    :href="route('user.detail', $user->id)"></flux:button> --}}

                                    <flux:dropdown align="end">
                                        <flux:button size="sm" icon="ellipsis-vertical" icon:variant="outline">
                                        </flux:button>
                                        <flux:navmenu>
                                            <flux:navmenu.item icon="pencil"
                                                wire:click="$dispatch('edit-user', { id: {{ $user->id }} })">
                                                Edit
                                            </flux:navmenu.item>
                                            <flux:navmenu.item icon="trash" variant="danger"
                                                wire:click="confirmDeletion('{{ $user->id }}')">
                                                Delete
                                            </flux:navmenu.item>
                                        </flux:navmenu>
                                    </flux:dropdown>
                                </flux:button.group>
                            </flux:table.cell>
                        @endhasanyrole
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="4" class="text-center">Tidak ada data</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    {{-- form user --}}
    @livewire('user.form')

    {{-- modal delete user --}}
    <flux:modal x-on:close="$wire.refreshPage()" name="delete-user" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Hapus User {{ $user_to_delete?->name }}?</flux:heading>
                <flux:text class="mt-2">
                    Anda akan menghapus user ini.<br>
                    Tindakan ini tidak dapat dibatalkan.
                </flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">Batal</flux:button>
                </flux:modal.close>
                <flux:button type="submit" wire:click="delete" variant="danger">Hapus user</flux:button>
            </div>
        </div>
    </flux:modal>
</section>
