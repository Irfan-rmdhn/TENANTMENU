<?php

namespace App\Livewire\Front\Part;

use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy]
class Cta extends Component
{
    public $mode = 'default';

    public function mount($mode = 'default')
    {
        $this->mode = $mode;
    }

    public function render()
    {
        return view('livewire.front.part.cta');
    }
}
