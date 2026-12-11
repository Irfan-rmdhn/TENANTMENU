@props([
    'tenant' => false,
    'menu' => false,
    'label' => 'Pesan',
])

@php
    $text = "https://wa.me/{$tenant->whatsapp_number}?text=Halo {$tenant->name}, saya ingin memesan menu {$menu->name}";
    $label .= " <strong>". str()->words($menu->name, 2) ."</strong> Sekarang";
@endphp

<flux:tooltip :content="'Pesan ' . $menu->name . ' dari ' . $tenant->name .' sekarang'">
    <a href="{{ $text }}" class="w-full flex flex-col md:flex-row gap-2 justify-center items-center text-xl font-extralight text-wrap bg-[#25D366]! hover:bg-[#25D366]/80! rounded-lg shadow h-auto md:h-10 mt-3">
        <flux:icon name="whatsapp" icon:variant="outline" class="size-10 md:size-14"></flux:icon>
        <span class="px-2 pb-2 text-center">
            {!! $label !!}
        </span>
    </a>
</flux:tooltip>
