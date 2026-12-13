<?php

namespace App\Http\Livewire\Admin\Forms;

use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Models\DevicesControlPump;
use App\Models\DeviceTracker;
use App\Models\DeviceType;
use App\Models\Hole;
use Livewire\Component;

class AddGps extends Component
{
    public $birthday = '';
    public $name ;
    public $mobile ;
    public $serial_number ;
    public $is_configed=0 ;

    protected $listeners = [
        'setBirthDay',
    ];
    public function mount()
    {

        $this->birthday = today()->toDateString();

    }
    protected $rules = [

        'name' => 'required|string',
        'is_configed' => 'required',
        'serial_number' => 'required|string|unique:device_tracker',
        'mobile' => 'required|mobile|unique:device_tracker',
    ];


    public function setBirthDay($unix)
    {
        $this->birthday = date('Y-m-d', (int)substr($unix, 0, -3));
    }


    public function store()
    {
        $this->validate();

        $controlpump=DeviceTracker::query()->where('mobile',$this->mobile)->count();

        if (!$controlpump)
        {

            DeviceTracker::query()
                ->create([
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
        return view('livewire.admin.forms.add-gps')->layout('layouts.tailwind-admin');
    }
}
