<?php

namespace App\Http\Livewire\Admin;

use App\Models\Owner;
use Livewire\Component;

class ShowCartOwner extends Component
{
    public $owner;
    public $width;
    public $height;


    public function mount(Owner $owner)
    {
        $this->owner = $owner;
        $this->width = 323;
        $this->height = 204;

    }

    public function render()
    {
        return view('livewire.admin.show-cart-owner')->layout('layouts.tailwind-admin');
    }
}
