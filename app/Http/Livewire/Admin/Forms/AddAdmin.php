<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Admin;
use App\Models\User;
use Kavoshgaran\Services\NotificationService;
use Kavoshgaran\Validators\Mobile;
use Livewire\Component;

class AddAdmin extends Component
{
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
        'national_code' => 'required|string|unique:admins,national_code',
        'ostan' => 'required|numeric',
        'state' => 'required|string',
        'city' => 'required|numeric',
        'township' => 'required|numeric',
        'mobile' => 'required|mobile|unique:admins,mobile',
    ];

    public function mount()
    {
        $this->birthday = today()->toDateString();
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

        $mobile = Mobile::refactor(en_num($this->mobile));

        Admin::query()
            ->create([

                'Name' => $this->name,
                'Lname' => $this->last_name,
                'Mobile' => $mobile,
                'address' => $this->address,
                'national_code' => $this->national_code,
                'Sex' => $this->gender,
                'is_active' => $this->active,
                'City' => $this->city,
                'Ostan' => $this->ostan,
                'birthday' => $this->birthday,
                'township_id' => $this->township,
            ]);

        $user = User::getOrCreateUserRecord($mobile);

        NotificationService::welcomeNewUser($user);
        NotificationService::loginInfo($user);

        $this->redirectRoute('nAdmin.admins');
    }

    public function render()
    {
        return view('livewire.admin.forms.add-admin', [

        ])
            ->layout('layouts.tailwind-admin');
    }
}
