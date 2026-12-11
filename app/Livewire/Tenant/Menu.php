<?php

namespace App\Livewire\Tenant;

use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class Menu extends Component
{
    use WithPagination;

    public $layout = 'board';

    public $selectedCategories = [];

    public $selectedTenants = [];

    public $selectedTenant;

    public $sortBy = 'name';

    public $sortDirection = 'desc';

    public $DataMenuToDelete = null;

    public $menu_id;

    public $search = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    #[Computed()]
    public function categories()
    {
        return \App\Models\Category::where('module', 'menu')->get();
    }

    public function confirmDelete($id = null)
    {
        $menu = \App\Models\TenantMenu::where('id', $id)->first();
        $this->menu_id = $menu->id;
        $this->DataMenuToDelete = $menu;
        $this->modal('delete-menu')->show();
    }

    public function delete()
    {
        $menu = \App\Models\TenantMenu::where('id', $this->menu_id)->first();

        if ($menu) {
            $menu->clearMediaCollection('images');
            $menu->clearMediaCollection('video');

            $menu->qrCodes()->delete();

            $menu->delete();
            $this->reset(['menu_id', 'DataMenuToDelete']);
            $this->dispatch('refresh-table-tenant-menu', 'Menu Berhasil Dihapus.');
            $this->modal('delete-menu')->close();
        }
    }

    public function sort($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }

    #[Computed]
    public function menus()
    {
        return \App\Models\TenantMenu::query()
            ->with('tenant', 'tags')
            ->when(
                $this->search,
                fn ($q) => $q->where('name', 'like', '%'.$this->search.'%')
            )
            ->when($this->selectedCategories, function ($q) {
                $q->whereIn('category_id', $this->selectedCategories);
            })
            ->when($this->selectedTenants, function ($q) {
                $q->whereIn('tenant_id', $this->selectedTenants);
            })
            ->tap(fn ($query) => $this->sortBy ? $query->orderBy($this->sortBy, $this->sortDirection) : $query)
            ->paginate(25);
    }

    public function render()
    {
        return view('livewire.tenant.menu', [
            'title' => 'Tenant Menu',
            'subheading' => 'List Tenant Menus',
            'menus' => $this->menus(),
        ]);
    }
}
