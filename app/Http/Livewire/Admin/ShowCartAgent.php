<?php

namespace App\Http\Livewire\Admin;

use App\Models\Agent;
use Livewire\Component;

class ShowCartAgent extends Component
{
    public $agent;
    public $width;
    public $height;


    public function mount(Agent $agent)
    {

        $this->agent = $agent;
        $this->width = 323;
        $this->height = 204;

    }

    public function render()
    {
        return view('livewire.admin.show-cart-agent')->layout('layouts.tailwind-admin');
    }
}
