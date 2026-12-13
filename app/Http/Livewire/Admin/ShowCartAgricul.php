<?php

namespace App\Http\Livewire\Admin;

use App\Models\Agricul;
use Livewire\Component;

class ShowCartAgricul extends Component
{
    public $agriculture;
    public $width;
    public $height;

    public function mount(Agricul $agriculture)
    {
        $this->agriculture = $agriculture;
        $this->width = 323;
        $this->height = 204;
    }

    public function render()
    {

        return view('livewire.admin.show-cart-agricul')->layout('layouts.tailwind-admin');
    }
}
