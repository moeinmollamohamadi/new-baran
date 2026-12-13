<?php

namespace App\Http\Livewire\Admin;

use App\Models\Device;
use Livewire\Component;

class ShowDevice extends Component
{
    public $device;
    public $hole;

    public function mount(Device $device)
    {
        $this->device = $device;
        $this->hole = $device->hole;
    }

}
