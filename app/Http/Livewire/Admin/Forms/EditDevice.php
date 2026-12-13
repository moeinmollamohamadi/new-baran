<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Device;
use Illuminate\Validation\Rule;
use Livewire\Component;

class EditDevice extends Component
{
    public $device;

    public $code = '';
    public $giah = '';
    public $birthday = '';
    public $type = 0;
    public $charge = 0;

    public $startup = 0;
    public $config = 0;

    protected $listeners = [
        'setBirthDay',
    ];

    public function mount(Device $device)
    {
        $this->device = $device;

        $this->code = $device->code ?? Device::query()->max('code') + 1;
        $this->type = $device->type_id;
        $this->config = $device->IsConfiged;
        $this->startup = $device->IsConfiged;
        $this->giah = $device->Giah;
        $this->charge = $device->Latest_Sim_Charge;
        $this->birthday = $device->Date ?? today()->toDateString();
    }

    public function setBirthDay($unix)
    {
        $this->birthday = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        $this->device->update([
            'code' => $this->code,
            'type_id' => $this->type,
            'IsConfiged' => $this->config,
            'Is_StartUp' => $this->startup,
            'Giah' => $this->giah,
            'Date' => $this->birthday,
            'Latest_Sim_Charge' => $this->charge,
        ]);

        $this->emitSelf('saved');
    }

    protected function getRules()
    {
        return [
//            'code' => 'required|unique:devices,code',
            'code' => ['required',  Rule::unique('devices', 'code')->ignore($this->device ? $this->device->id : 0)],
            'giah' => 'required|string',
            'charge' => 'required|numeric',
            'type' => 'required|numeric',
        ];
    }
}
