<x-slot:title>{{ $title }}</x-slot:title>
<x-slot:subheading>{{ $subheading }}</x-slot:subheading>

<section class="space-y-3">
    <div class="flex justify-between items-center">
        <flux:heading level="1" size="xl">
            {{ $title }}
            <flux:subheading>{{ $subheading }}</flux:subheading>
        </flux:heading>

        <div>
            @if ($this->isGlobal())
                <flux:button icon="arrow-left" variant="filled" :href="route('tenant.menu')">
                    Kembali ke Tenant Menu
                </flux:button>
            @else
                <flux:button icon="arrow-left" variant="filled" :href="route('tenant.detail', $tenant)">
                    Kembali ke Tenant
                </flux:button>
            @endif
        </div>
    </div>

    <flux:separator />

    <form wire:submit="save" class="space-y-3">
        <div class="flex flex-col md:flex-row justify-between gap-6 space-y-3">
            <div class="w-full md:w-1/2 space-y-3">
                @if ($this->isGlobal())
                    <flux:select wire:model="tenant_id" label="Tenant" variant="listbox"
                        placeholder="Pilih Tenant">
                        @foreach ($this->tenants as $tenant)
                            <flux:select.option value="{{ $tenant->id }}">{{ $tenant->name }}</flux:select.option>
                        @endforeach
                    </flux:select>
                @endif

                <flux:input wire:model="name" label="Nama" placeholder="Masukkan nama menu" />

                <flux:select wire:model="category_id" label="Kategori" variant="listbox" placeholder="Pilih Kategori">
                    @foreach ($this->categories as $category)
                        <flux:select.option value="{{ $category->id }}">{{ $category->name }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:input wire:model.integer="price" type="number" label="Harga"
                    placeholder="Masukkan harga menu" />

                <flux:editor wire:model="description" label="Deskripsi" placeholder="Masukkan deskripsi" class="**:data-[slot=content]:min-h-[100px]! **:data-[slot=content]:max-h-[250px]!" />

                <flux:pillbox wire:model="selectedTags" variant="combobox" multiple>
                    <x-slot name="input">
                        <flux:pillbox.input wire:model.live.debounce.2s="search_tag" placeholder="Pilih tags..." />
                    </x-slot>

                    @foreach ($this->tags as $tag)
                        <flux:pillbox.option :value="$tag->id">{{ $tag->name }}</flux:pillbox.option>
                    @endforeach

                    <flux:pillbox.option.create wire:click="createTag" min-length="2">
                        Buat tag baru: "<span wire:text="search_tag"></span>"
                    </flux:pillbox.option.create>
                </flux:pillbox>
            </div>

            <flux:separator vertical />

            <div class="w-full md:w-1/2 space-y-3">
                <div>
                    <flux:heading level="4" size="lg" class="font-normal flex gap-1 items-end">
                        Video <span class="text-xs">(opsional)</span>
                    </flux:heading>

                    @if (!$video)
                        <flux:file-upload wire:model.live="video" accept="video/mp4">
                            <flux:file-upload.dropzone heading="Drop files here or click to browse"
                                text="MP4 up to 10MB" with-progress inline />
                        </flux:file-upload>
                    @endif
                </div>

                @if ($video)
                    <div class="mt-4 p-4 border rounded-lg dark:border-stone-700">
                        @php
                            $previewUrl = is_string($video) ? $video : $video->temporaryUrl();
                        @endphp

                        <div class="aspect-video w-full mb-3 overflow-hidden rounded-md bg-black">
                            <video src="{{ $previewUrl }}" controls class="w-full h-full"></video>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="text-sm truncate">
                                {{ is_string($video) ? 'Video Terpasang' : $video->getClientOriginalName() }}
                            </div>

                            <div class="flex items-center gap-4">
                                <flux:switch wire:model.live="is_video_enabled" label="Enable" size="sm" />
                                <flux:button variant="danger" size="sm" icon="trash" wire:click="removeVideo" />
                            </div>
                        </div>
                    </div>
                @endif

                <flux:separator variant="subtle" />

                <div class="space-y-3">
                    <flux:heading level="4" size="lg" class="font-normal flex gap-1 items-end">
                        Images <span class="text-xs">(required, bisa lebih dari satu)</span>
                    </flux:heading>

                    <flux:file-upload wire:model="images" multiple accept="image/png,image/jpg,image/gif">
                        <flux:file-upload.dropzone heading="Drop files here or click to browse"
                            text="JPG, PNG, GIF up to 10MB" with-progress inline />
                    </flux:file-upload>

                    @if ($images)
                        <div class="mt-4 flex flex-col gap-2">
                            @foreach ($images as $key => $image)
                                @php
                                    $isExisting = is_array($image);

                                    $previewUrl = $isExisting ? $image['url'] : $image->temporaryUrl();

                                    $heading = $isExisting ? 'Existing Image' : $image->getClientOriginalName();
                                @endphp

                                <flux:file-item :heading="$heading" :image="$previewUrl"
                                    wire:key="media-{{ $isExisting ? $image['id'] : $key }}">
                                    <x-slot name="actions">
                                        @if ($isExisting)
                                            <flux:switch wire:model.live="is_images_enabled.{{ $image['id'] }}"
                                                label="Enable" size="sm" />
                                        @else
                                            <flux:switch wire:model.live="new_images_enabled.{{ $key }}"
                                                label="Enable" size="sm" />
                                        @endif

                                        <flux:file-item.remove
                                            wire:confirm="Apakah Anda yakin ingin menghapus gambar ini?"
                                            wire:click="removeImage({{ $key }})" />
                                    </x-slot>
                                </flux:file-item>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <flux:separator />

        <div class="flex gap-3">
            <flux:spacer />
            <flux:button type="submit" icon:trailing="send-horizontal" variant="primary">
                {{ $is_edit ? 'Update' : 'Tambah' }} Menu
            </flux:button>
        </div>
    </form>
</section>
