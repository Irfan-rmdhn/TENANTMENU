<?php

use App\Models\Promotion;
use Livewire\Component;

new class extends Component
{
    public Promotion $promotion;
};
?>

<div>
    @island(lazy: true)
    <flux:modal.trigger name="image-modal-{{ $promotion->id }}" class="cursor-pointer">
        <img src="{{ $promotion->image }}" class="aspect-video h-10 object-cover rounded-md shadow-sm border opacity-50 hover:opacity-100 transition-opacity duration-200" alt="banner">
    </flux:modal.trigger>

    <flux:modal name="image-modal-{{ $promotion->id }}" class="p-1! w-full">
        <img src="{{ $promotion->image }}" class="aspect-video w-full object-cover rounded-md shadow-sm border" alt="banner">
    </flux:modal>
    @endisland
</div>
