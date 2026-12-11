<?php

namespace App\Livewire\Front\Part;

use App\Models\Tenant;
use Livewire\Component;

class TenantCard extends Component
{
    public Tenant $tenant;

    public function render()
    {
        return view('livewire.front.part.tenant-card');
    }
}
