<x-slot:title>{{ $page_heading }}</x-slot:title>

<section id="content" class="space-y-4">
    <div class="flex items-center justify-between">
        <flux:heading level="1" size="xl">
            {{  $page_heading }}
            <flux:subheading>Isi detail informasi promosi di bawah ini.</flux:subheading>
        </flux:heading>
    </div>

    <flux:separator variant="subtle" />

    <form wire:submit="save" class="space-y-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7 space-y-6">
                <flux:card class="p-4!">
                    <div class="space-y-6">
                        <flux:input wire:model="title" label="Judul Promo" placeholder="Contoh: Diskon Akhir Tahun" />

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <flux:select wire:model="category_id" label="Kategori" variant="listbox"
                                placeholder="Pilih Kategori">
                                @foreach ($this->categories as $category)
                                    <flux:select.option value="{{ $category->id }}">{{ $category->name }}
                                    </flux:select.option>
                                @endforeach
                            </flux:select>

                            <flux:select wire:model.live="promo_type" label="Tipe Promo" variant="listbox">
                                <flux:select.option value="percentage">Persentase (%)</flux:select.option>
                                <flux:select.option value="fixed_amount">Nominal (Rp)</flux:select.option>
                            </flux:select>
                        </div>

                        <flux:field>
                            <flux:label>Besar Promo (Nominal/Persen)</flux:label>
                            <flux:input.group>
                                <flux:input.group.prefix class="bg-slate-50">
                                    {{ $promo_type === 'percentage' ? '%' : 'Rp' }}
                                </flux:input.group.prefix>
                                <flux:input wire:model.live="value" type="number" placeholder="0" />
                            </flux:input.group>
                            <flux:error name="value" />
                        </flux:field>

                        <flux:textarea wire:model="description" label="Deskripsi Lengkap" placeholder="Jelaskan detail promo..." rows="5" />
                    </div>
                </flux:card>
            </div>


            <div class="lg:col-span-5 space-y-4">

                <flux:card class="p-4!">
                    <flux:date-picker label="Durasi promo" wire:model="date_range" mode="range" />
                </flux:card>

                <flux:card class="p-4!">
                    <div class="space-y-4">
                        <flux:heading level="2" size="lg">Media Promosi</flux:heading>

                        <flux:file-upload wire:model="image" accept="image/png,image/jpg,image/gif">
                            <flux:file-upload.dropzone heading="Upload Gambar" text="PNG, JPG hingga 10MB"
                                with-progress />
                        </flux:file-upload>

                        <flux:error name="image" />

                        @if ($image || $currentImage)
                            @php
                                if ($image) {
                                    $previewUrl = is_string($image) ? $image : $image->temporaryUrl();
                                    $heading = is_string($image) ? 'Ga  mbar Saat Ini' : $image->getClientOriginalName();
                                } else {
                                    $previewUrl = is_string($currentImage)
                                        ? $currentImage
                                        : $currentImage->temporaryUrl();
                                    $heading = is_string($currentImage)
                                        ? 'Gambar Saat Ini'
                                        : $currentImage->getClientOriginalName();
                                }
                            @endphp
                            <div class="mt-2">
                                <flux:file-item :heading="$heading" :image="$previewUrl">
                                    <x-slot name="actions">
                                        <flux:file-item.remove wire:click="deleteImage" />
                                    </x-slot>
                                </flux:file-item>
                            </div>
                        @endif
                    </div>
                </flux:card>

                <flux:card class="p-3 bg-slate-50! rounded-lg border border-slate-200">
                    <flux:field variant="inline" class="gap-y-0!">
                        <flux:checkbox wire:model="is_active" />

                        <flux:label>Status aktivasi</flux:label>
                        <flux:description>Aktifkan agar promo aktif</flux:description>

                        <flux:error name="is_active" />
                    </flux:field>
                </flux:card>

            </div>
        </div>

        <flux:separator variant="subtle" />

        <div class="flex justify-end gap-3">
            <flux:button href="{{ route('promotion.index') }}" variant="ghost">Batal</flux:button>
            <flux:button type="submit" variant="primary" icon="plus" class="px-8">
                Simpan Promosi
            </flux:button>
        </div>
    </form>
</section>
