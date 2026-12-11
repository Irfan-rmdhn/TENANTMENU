<section class="w-full">
    @include('partials.master-heading')

    <x-master.layout :heading="'Category ' . $heading" :subheading="'Create or update category ' . $subheading">
        <flux:separator />

        <flux:table :paginate="$items">
            <flux:table.columns>
                <flux:table.column>Name</flux:table.column>
                <flux:table.column>Image</flux:table.column>
                <flux:table.column>Video</flux:table.column>
                <flux:table.column>Deskripsi</flux:table.column>
                {{-- <flux:table.column>Module</flux:table.column> --}}
                <flux:table.column>Status</flux:table.column>
                <flux:table.column></flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($items as $item)
                    <flux:table.row :key="$item->id">
                        <flux:table.cell class="whitespace-nowrap font-medium">
                            {{ $item->name }}
                        </flux:table.cell>

                        <flux:table.cell>
                            @php
                                $imageUrl = $item->getFirstMediaUrl('image') ?: $item->thumbnail;
                            @endphp

                            @if ($imageUrl)
                                <img src="{{ $imageUrl }}" size="sm" class="rounded-lg shadow-sm" width="50"
                                    height="50" />
                            @else
                                <div
                                    class="size-8 rounded-lg bg-zinc-100 dark:bg-white/10 flex items-center justify-center">
                                    <img class="size-4 text-zinc-400" width="100" height="100" />
                                </div>
                            @endif
                        </flux:table.cell>

                        <flux:table.cell>
                            @php
                                $videoUrl = $item->getFirstMediaUrl('video');
                            @endphp

                            @if ($videoUrl)
                                <video src="{{ $videoUrl }}" size="sm" class="rounded-lg shadow-sm" width="50" height="50"> </video>
                            @endif
                        </flux:table.cell>


                        <flux:table.cell class="whitespace-nowrap font-medium">
                            {{ $item->description }}
                        </flux:table.cell>

                        {{-- <flux:table.cell>
                            <flux:badge size="sm" color="zinc" inset="top bottom">
                                {{ strtoupper($item->module) }}
                            </flux:badge>
                        </flux:table.cell> --}}

                        <flux:table.cell>
                            <flux:badge size="sm" :color="$item->is_active ? 'green' : 'red'" inset="top bottom">
                                {{ $item->is_active ? 'Aktif' : 'Tidak aktif' }}
                            </flux:badge>
                        </flux:table.cell>

                        <flux:table.cell>
                            <flux:dropdown>
                                <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal"
                                    inset="top bottom" />
                                <flux:menu>
                                    <flux:menu.item icon="pencil-square" wire:click="edit({{ $item->id }})">Edit
                                    </flux:menu.item>
                                    <flux:menu.item icon="trash" variant="danger" wire:click="deleteCategory({{ $item->id }})" wire:confirm="Apakah anda ingin menghapus category ini?">Delete</flux:menu.item>
                                </flux:menu>
                            </flux:dropdown>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>

        {{-- modal form --}}
        <flux:modal name="simpan-category" class="w-full lg:max-w-4xl">
            <form wire:submit="save" class="space-y-6 flex flex-col md:flex-row justify-between gap-8 items-start">
                <div class="w-full md:w-1/2 space-y-4">
                    <div>
                        <flux:heading size="lg">Simpan Kategori</flux:heading>
                        <flux:subheading>Isi detail informasi kategori untuk modul {{ $module }}.
                        </flux:subheading>
                    </div>

                    <flux:input wire:model="name" label="Name" placeholder="Nama kategori" />

                    <flux:textarea wire:model="description" label="Deskripsi Lengkap"
                        placeholder="Jelaskan detail kategori..." rows="5" />
                </div>

                <div class="w-full md:w-1/2 space-y-6">
                    <div class="space-y-3">
                        <flux:heading level="4" size="lg" class="font-normal flex gap-1 items-end">
                            Video <span class="text-xs text-zinc-400">(opsional)</span>
                        </flux:heading>

                        @php
                            $oldVideo = isset($category) && $category->hasMedia('video') && !$is_delete_video;

                            $url = null;
                            if ($video && is_object($video)) {
                                $url = $video->temporaryUrl();
                            }
                            elseif ($oldVideo) {
                                $url = $category->getFirstMediaUrl('video');
                            }
                        @endphp

                        @if (!$oldVideo)
                            <flux:file-upload wire:model.live="video" accept="video/mp4">
                                <flux:file-upload.dropzone heading="Upload Video" text="MP4 up to 10MB" with-progress
                                    inline />
                            </flux:file-upload>
                        @endif

                        @if ($url)

                            <div class="p-3 border rounded-lg dark:border-stone-700 bg-zinc-50 dark:bg-zinc-900 mt-2">
                                <div class="aspect-video w-full mb-3 overflow-hidden rounded-md bg-black relative">
                                    <video :key="$url" controls preload="auto" muted
                                        class="w-full h-full object-contain">
                                        <source src="{{ $url }}" type="video/mp4">
                                    </video>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-zinc-500 italic truncate mr-2">
                                        {{ $video ? $video->getClientOriginalName() : 'Video Terpasang' }}
                                    </span>
                                    <flux:button variant="danger" size="xs" icon="trash"
                                        wire:click="deleteVideo" />
                                </div>
                            </div>
                        @endif
                    </div>

                    <flux:separator variant="subtle" />

                    <div class="space-y-3">
                        <flux:heading level="4" size="lg" class="font-normal flex gap-1 items-end">
                            Images <span class="text-xs text-zinc-400">(opsional)</span>
                        </flux:heading>

                        <flux:file-upload wire:model="image" accept="image/png,image/jpg,image/gif">
                            <flux:file-upload.dropzone heading="Upload Gambar" text="JPG, PNG up to 10MB" with-progress
                                inline />
                        </flux:file-upload>

                        @php
                            $showOldImage = isset($category) && $category->hasMedia('image') && !$is_delete_image;
                        @endphp

                        @if ($image || $showOldImage)
                            <div class="mt-2">
                                <flux:file-item
                                    heading="{{ $image ? $image->getClientOriginalName() : 'Gambar Terpasang' }}"
                                    image="{{ $image ? $image->temporaryUrl() : $category->getFirstMediaUrl('image') }}"
                                    size="{{ $image ? $image->getSize() : '' }}">
                                    <x-slot name="actions">
                                        <flux:file-item.remove wire:click="deleteImage" />
                                    </x-slot>
                                </flux:file-item>
                            </div>
                        @endif
                    </div>

                    <div class="pt-2">
                        <flux:checkbox label="Status aktivasi" wire:model="is_active" />
                        <flux:error name="is_active" />
                    </div>

                    <div class="flex pt-4">
                        <flux:spacer />
                        <flux:button type="submit" variant="primary">Simpan Kategori</flux:button>
                    </div>
                </div>
            </form>
        </flux:modal>
    </x-master.layout>
</section>
