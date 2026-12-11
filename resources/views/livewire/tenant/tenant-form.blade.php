<div>
    <flux:modal name="new-tenant" class="w-full lg:max-w-4xl 2xl:max-w-7xl" :dismissible="false"
        x-on:close="$wire.clearForm()">
        <div class="space-y-3">
            <flux:heading level="2" size="lg">{{ $is_edit ? 'Edit' : 'Tambah' }} Tenant</flux:heading>

            <flux:separator />

            <form wire:submit="save" class="space-y-3">
                <flux:input wire:model="name" label="Nama" placeholder="Masukkan nama" />

                {{-- <flux:input wire:model="slug" label="Slug" placeholder="Masukkan slug" /> --}}

                <flux:select wire:model="category_id" label="Kategori" variant="listbox" placeholder="Pilih Kategori">
                    @foreach ($this->categories as $category)
                        <flux:select.option value="{{ $category->id }}">{{ $category->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:field>
                    <flux:label>Nomor WhatsApp</flux:label>
                    <flux:input.group>
                        <flux:input.group.prefix>62</flux:input.group.prefix>
                        <flux:input wire:model="whatsapp_number" placeholder="Masukkan nomor WhatsApp" />
                    </flux:input.group>
                    <flux:error name="whatsapp_number" />
                </flux:field>

                <flux:textarea wire:model="description" label="Deskripsi" placeholder="Masukkan deskripsi">
                    <flux:error name="description" />
                </flux:textarea>

                <flux:file-upload accept="image/jpg, image/png, image/jpeg" wire:model="photo" label="Logo">
                    <flux:file-upload.dropzone heading="Click to browse" text="JPG, PNG, JPEG" />
                </flux:file-upload>

                @if ($photo)
                    <div class="mt-4 flex flex-col gap-2">
                        <flux:file-item heading="Profile_pic.jpg"
                        :image="is_string($photo) ? $photo : $photo->temporaryUrl()"
                            size="162400">
                            <x-slot name="actions">
                                <flux:file-item.remove wire:click="$set('photo', null)"/>
                            </x-slot>
                        </flux:file-item>
                    </div>
                @endif

                <flux:field variant="inline">
                    <flux:checkbox wire:model="is_active" placeholder="Masukkan is_active" />
                    <flux:label>Is Active</flux:label>
                    <flux:error name="is_active" />
                </flux:field>

                <flux:button type="submit" icon="plus" variant="primary">
                    {{ $is_edit ? 'Edit' : 'Tambah' }} Tenant
                </flux:button>
            </form>
        </div>
    </flux:modal>
</div>
