<?php

namespace App\Http\Livewire\Admin;

use App\Models\Pest;
use Livewire\Component;

class ShowPest extends Component
{
    public $pest;

    public function mount(Pest $pest)
    {
        $this->pest = $pest;
    }
}
