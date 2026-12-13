<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Admin;
use App\Models\City;
use App\Models\Township;
use Illuminate\Support\Carbon;
use Livewire\Component;

class EditAdmin extends Component
{
    public $admin;

    public $name = '';
    public $last_name = '';
    public $mobile = '';
    public $national_code = '';
    public $address = '';
    public $birthday = '';
    public $ostan = 34;
    public $state = 'کرمان';
    public $city = 8;
    public $township = 47;
    public $gender = 0;
    public $active = 0;

    protected $listeners = ['setBirthDay'];
    protected $rules = [

        'name' => 'required|string|min:3',
        'last_name' => 'required|string|min:3',
        'address' => 'required|string',
        'national_code' => 'required|string',
        'ostan' => 'required|numeric',
        'state' => 'required|string',
        'city' => 'required|numeric',
        'township' => 'required|numeric',
        'mobile' => 'required|mobile',
    ];

    public function mount(Admin $admin)
    {
        $this->admin = $admin;

        $this->name = $admin->Name;
        $this->last_name = $admin->Lname;
        $this->mobile = $admin->Mobile;
        $this->ostan = $admin->Ostan;
        $this->city = $admin->City;
        $this->gender = $admin->Sex;
        $this->active = $admin->is_active;
        $this->national_code = $admin->national_code;
        $this->address = $admin->address;
        $this->township = $admin->township_id;
        $this->state = $admin->township_id ? Township::query()->find($this->township)['state'] : 'کرمان';

        $this->birthday = Carbon::parse($admin->birthday)->toDateString();
    }

    public function updatedState($state)
    {
        $this->township = Township::query()->where('state', $state)->value('id');
    }

    public function updatedOstan($ostan)
    {
        $this->city = City::query()->where('Ostan', $ostan)->value('City');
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

        $check=Admin::query()
            ->where('Mobile',$this->mobile)
            ->where('Mobile','!=',$this->admin->Mobile)
            ->first();


        if (!isset($check)){
            $this->admin->update([

                'Name' => $this->name,
                'Lname' => $this->last_name,
                'Mobile' => $this->mobile,
                'address' => $this->address,
                'national_code' => $this->national_code,
                'Sex' => $this->gender,
                'is_active' => $this->active,
                'City' => $this->city,
                'Ostan' => $this->ostan,
                'birthday' => $this->birthday,
                'township_id' => $this->township,
            ]);
            $this->redirectRoute('nAdmin.admins');

        }else{
            session()->flash('error', 'این شماره موبایل قبلا ثبت شده است.');
        }


    }

    public function render()
    {
        return view('livewire.admin.forms.edit-admin', [

        ])
            ->layout('layouts.tailwind-admin');
    }
}
