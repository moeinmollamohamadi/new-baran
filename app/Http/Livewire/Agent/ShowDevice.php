<?php

namespace App\Http\Livewire\Agent;

use App\Models\Device;
use Livewire\Component;

class ShowDevice extends Component
{
    public $device;
    public $hole;
    public $alert;
    public $config;
    public $state;

    public function mount(Device $device)
    {
        $this->device = $device;
        $this->hole = $device->hole;
        $this->alert = request('alert', 0);
        $this->config = request('config', 0);
        $this->state = request('state', 0);
    }

}
