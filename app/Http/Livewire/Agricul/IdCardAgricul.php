<?php

namespace App\Http\Livewire\Agricul;

use Livewire\Component;

class IdCardAgricul extends Component
{
    public $width;
    public $height;

    public function mount()
    {
        $this->width = 323;
        $this->height = 204;
    }

    public function render()
    {

        return view('livewire.agricul.id-card-agricul', ['agriculture' => auth()->user()->agricul]);
    }
}
