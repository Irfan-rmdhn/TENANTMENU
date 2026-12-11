<?php

namespace App\Livewire\Tenant\Part;

use App\Models\TenantMenu;
use Livewire\Component;

class TenantMenuCard extends Component
{
    public TenantMenu $menu;

    public $variant = 'default';

    public $text;

    public $layout;

    public function mount(TenantMenu $menu)
    {
        $this->menu = $menu;
    }

    public function render()
    {
        return view('livewire.tenant.part.tenant-menu-card');
    }
}
