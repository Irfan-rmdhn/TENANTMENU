<?php

namespace App\Livewire\Front\Part;

use App\Models\Category;
use Livewire\Component;
use SmartCache\Facades\SmartCache;

class Categories extends Component
{
    public function render()
    {
        return view('livewire.front.part.categories', [
            'categories' => SmartCache::remember('categories', 60, fn () => Category::withCount('menus')->where('module', 'menu')->get()),
        ]);
    }
}
