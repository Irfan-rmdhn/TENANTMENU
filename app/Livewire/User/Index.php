<?php

namespace App\Livewire\User;

use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $user_to_delete;

    public $search;

    #[On('reset-tabel-user')]
    public function refreshPage()
    {
        $this->reset();
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDeletion($id)
    {
        if ($id == auth()->id()) {
            Flux::toast(heading: 'Tindakan dilarang', text: 'Anda tidak dapat menghapus diri anda sendiri dari sistem', variant: 'danger');

            return;
        }

        $user = \App\Models\User::find($id);

        $this->user_to_delete = $user;

        Flux::modal('delete-user')->show();
    }

    public function delete()
    {
        // $this->user_to_delete->removeRole($this->user_to_delete->getRoleNames()->first());
        $this->user_to_delete->removeRole($this->user_to_delete->getRoleNames());
        $this->user_to_delete->delete();
        $this->refreshPage();
        Flux::modal('delete-user')->close();
    }

    #[Computed]
    public function users()
    {
        return \App\Models\User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            })
            ->when(auth()->user()->hasRole('admin'), function ($query) {
                $query->withoutRole('superadmin');
            })
            ->when(auth()->user()->hasRole('staff'), function ($query) {
                $query->withoutRole(['superadmin', 'admin']);
            })
            ->latest()
            ->paginate(7)
            ->withQueryString();
    }

    public function render()
    {
        return view(
            'livewire.user.index',
            [
                'title' => 'Manajemen User',
                'subheading' => 'List of user',
            ]
        );
    }
}
