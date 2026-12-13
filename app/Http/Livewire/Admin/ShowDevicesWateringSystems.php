<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;

class ShowDevicesWateringSystems extends Component
{
    public function render()
    {
        return view('livewire.admin.show-devices-watering-systems')->layout('layouts.tailwind-admin');
    }
}
