<?php

namespace App\Livewire\Front\Part;

use App\Models\Category;
use Livewire\Component;

class CategoryCard extends Component
{
    public Category $category;

    public string $width = 'w-full';

    public function render()
    {
        return view('livewire.front.part.category-card');
    }
}
