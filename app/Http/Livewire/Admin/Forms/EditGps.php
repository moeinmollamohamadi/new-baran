<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\DevicesControlPump;
use App\Models\DeviceTracker;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Component;

class EditGps extends Component
{
    public $birthday = '';
    public $name ;
    public $mobile ;
    public $device ;
    public $serial_number ;
    public $is_configed ;

    protected $listeners = [
        'setBirthDay',
    ];
    public function mount()
    {
        $this->device=DeviceTracker::query()->find(request('device_id'));
        if ($this->device){
            $this->birthday=Carbon::parse($this->device->installation_date)->toDateString() ?? today()->toDateString();
            $this->mobile=$this->device->mobile;
            $this->name=$this->device->name;
            $this->is_configed=$this->device->is_configed;
            $this->serial_number=$this->device->serial_number;
        }else
            $this->redirectRoute('nAdmin.devices-gps');


    }
    public function getRules()
    {
        return [

        'name' => 'required|string',
        'is_configed' => 'required',
        'mobile' => ['required', 'mobile', Rule::unique('device_tracker', 'mobile')->ignore($this->device ? $this->device->id : 0)],
        'serial_number' => ['required', 'string', Rule::unique('device_tracker', 'serial_number')->ignore($this->device ? $this->device->id : 0)],
        ];
    }


    public function setBirthDay($unix)
    {
        $this->birthday = date('Y-m-d', (int)substr($unix, 0, -3));
    }


    public function store()
    {
        $this->validate();

        if ($this->device)
        {

            $this->device->update
                ([
                    'name' => $this->name,
                    'mobile' => $this->mobile,
                    'is_configed' => $this->is_configed,
                    'serial_number' => $this->serial_number,
                    'installation_date' => $this->birthday,
                    'updated_at' => now() ,
                    'created_at' => now() ,
                ]);

            $this->redirectRoute('nAdmin.devices-gps');

        }
        else{
            session()->flash('error', 'برای این شماره قبلا ردیاب ثبت شده است.');

        }
    }

    public function render()
    {
        return view('livewire.admin.forms.edit-gps')->layout('layouts.tailwind-admin');
    }
}
