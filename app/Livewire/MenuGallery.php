<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class MenuGallery extends Component
{
    use WithPagination;

    public $layout {
        get => cache()->get(Auth::id().'-menu-gallery-layout', 'board');
        set => cache()->put(Auth::id().'-menu-gallery-layout', $value);
    }

    public $selectedCategories = [];

    public $selectedTenants = [];

    public $sortBy = 'name';

    public $search = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    #[Computed()]
    public function categories()
    {
        return \App\Models\Category::withCount('menus')->where('module', 'menu')->get();
    }

    #[Computed()]
    public function tenants()
    {
        return \App\Models\Tenant::paginate(10);
    }

    #[Computed]
    public function menus()
    {
        return \App\Models\TenantMenu::query()
            ->with('tenant', 'tags')
            ->when(
                $this->search,
                fn ($q) => $q->where('description', 'like', '%'.$this->search.'%')
                    ->where('name', 'like', '%'.$this->search.'%')
            )
            ->when($this->selectedCategories, function ($q) {
                $q->whereIn('category_id', $this->selectedCategories);
            })
            ->when($this->selectedTenants, function ($q) {
                $q->whereIn('tenant_id', $this->selectedTenants);
            })
            ->when($this->sortBy === 'name', function ($q) {
                $q->orderBy('name', 'asc');
            })
            ->when($this->sortBy === 'date', function ($q) {
                $q->orderBy('created_at', 'desc');
            })
            ->latest()
            ->paginate(6);
    }

    public function render()
    {
        return view('livewire.menu-gallery', [
            'title' => 'Tenant Menu',
            'subheading' => 'List Tenant Menus',
        ]);
    }
}
