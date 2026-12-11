<?php

namespace App\Livewire\Tenant;

use App\Models\Tenant;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $sortBy = 'created_at';

    public $sortDirection = 'desc';

    public $qr_code_tenant = '';

    public $tenant_slug = null;

    public $tenantToDelete = null;

    #[On('refresh-table-tenant')]
    public function refreshTable($message)
    {
        if ($message) {
            Flux::toast(
                heading: 'Berhasil!',
                text: $message,
                variant: 'success'
            );
        }
        $this->resetPage();
    }

    public function edit($slug)
    {
        $this->dispatch('edit-tenant', slug: $slug);
    }

    public function confirmDelete($slug)
    {
        $tenant = Tenant::where('slug', $slug)->first();
        $this->tenant_slug = $tenant->slug;
        $this->tenantToDelete = $tenant;
        $this->modal('delete-tenant')->show();
    }

    public function delete()
    {
        $tenant = Tenant::where('slug', $this->tenant_slug)->first();

        if ($tenant->photo) {
            $path = str_replace(asset('storage/'), '', $tenant->photo);
            Storage::disk('public')->delete($path);
        }

        if ($tenant->qr_code_path) {
            $path = str_replace(asset('storage/'), '', $tenant->qr_code_path);
            Storage::disk('public')->delete($path);
        }

        $tenant->qrCodes()->delete();

        $tenant->delete();
        $this->reset();
        $this->refreshTable('Tenant Berhasil Dihapus.');
        $this->modal('delete-tenant')->close();
    }

    public function render()
    {
        return view('livewire.tenant.index', [
            'title' => 'Manajemen Tenant',
            'subheading' => 'List of Tenant',
        ]);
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
    public function rows()
    {
        return Tenant::query()
            ->with('menus', 'tags')
            ->tap(fn ($query) => $this->sortBy ? $query->orderBy($this->sortBy, $this->sortDirection) : $query)
            ->withCount('menus')
            ->paginate(25);
    }
}
