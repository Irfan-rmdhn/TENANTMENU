<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Application')" :subheading=" __('Update the application settings')">
        <div class="space-y-4">
            @foreach ($settings as $item)
                @if (in_array($item['key'], ['favicon', 'logo']))
                <flux:file-upload wire:model="app.{{ $item['key'] }}" :label="$item['label']" class="inline-flex items-center gap-4">
                    <flux:file-upload.dropzone
                        heading="Drop files or click to browse"
                        text="JPG, PNG, GIF up to 10MB"
                        inline
                        with-progress
                    />

                    <div class="size-20">
                        <div class="
                            relative flex items-center justify-center size-20 rounded-full transition-colors cursor-pointer
                            border border-zinc-200 dark:border-white/10 hover:border-zinc-300 dark:hover:border-white/10
                            bg-zinc-100 hover:bg-zinc-200 dark:bg-white/10 hover:dark:bg-white/15 in-data-dragging:dark:bg-white/15
                        ">
                            @if ($app[$item['key']])
                                <img src="{{
                                    is_string($app[$item['key']])
                                        ? Storage::url($app[$item['key']])
                                        : $app[$item['key']]->temporaryUrl()
                                }}" class="size-full object-cover rounded-full" />
                            @else
                                <flux:icon name="image-off" class="text-zinc-500 dark:text-zinc-400" />
                            @endif
                        </div>
                    </div>
                </flux:file-upload>
                @else
                <flux:input
                    label="{{ $item['label'] }}"
                    wire:model="app.{{ $item['key'] }}"
                    placeholder="{{ $item['label'] }}"
                    required
                />
                @endif
            @endforeach

            <flux:button
                type="submit"
                wire:click="save"
                wire:loading.attr="disabled"
                variant="primary"
            >
                <span wire:loading.remove>Simpan Perubahan</span>
                <span wire:loading>Menyimpan...</span>
            </flux:button>

        </div>
    </x-settings.layout>
</section>
