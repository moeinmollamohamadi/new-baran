<?php

namespace App\Http\Livewire\Admin;

use App\Models\Hole;
use Livewire\Component;

class ShowHole extends Component
{
    public $hole;

    public function mount(Hole $hole)
    {
        $this->hole = $hole;
    }

}
