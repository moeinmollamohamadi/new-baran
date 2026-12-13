<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Agricul;
use App\Models\AgriculRegistration;
use App\Models\City;
use App\Models\Township;
use App\Models\User;
use Kavoshgaran\Services\NotificationService;
use Kavoshgaran\Validators\Mobile;
use Livewire\Component;

class AddAgricul extends Component
{
    public $name = '';
    public $last_name = '';
    public $national_code = '';
    public $madrak = '';
    public $mobile = '';
    public $address = '';
    public $ssn = '';
    public $cart = '';
    public $start_date = '';
    public $shaba = '';
    public $ostan = 34;
    public $state = 'کرمان';
    public $city = 8;
    public $township = 47;
    public $gender = 0;
    public $hole = 0;
    public $agricul_registration_id;

    protected $listeners = ['setStartDate'];

    public function mount()
    {
        $this->agricul_registration_id = request('agricul_id');

        if ($this->agricul_registration_id) {
            $agricul_registration = AgriculRegistration::query()->find($this->agricul_registration_id);

            $this->name = $agricul_registration->first_name;
            $this->last_name = $agricul_registration->last_name;
            $this->national_code = $agricul_registration->national_code;
            $this->madrak = $agricul_registration->madrak;
            $this->mobile = $agricul_registration->mobile;
            $this->shaba = $agricul_registration->shaba;

        }

        $this->start_date = today()->toDateString();
        $this->township = $hole->township_id ?? 47;
        $this->state = Township::query()->find($this->township)['state'];
    }

    public function updatedState($state)
    {
        $this->township = Township::query()->where('state', $state)->value('id');
    }

    public function updatedOstan($ostan)
    {
        $this->city = City::query()->where('Ostan', $ostan)->value('City');
    }

    public function setStartDate($unix)
    {
        $this->start_date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        if ($this->agricul_registration_id) {
            AgriculRegistration::query()->find($this->agricul_registration_id)->delete();
        }

        $mobile = Mobile::refactor(en_num($this->mobile));

        $agricul = Agricul::query()
            ->create([

                'Name' => $this->name,
                'Lname' => $this->last_name,
                'Mobile' => $mobile,
                'City' => $this->city,
                'Ostan' => $this->ostan,
                'township_id' => $this->township,
                'SSN' => $this->ssn??null,
                'Sex' => $this->gender,
                'Madrak' => $this->madrak,
                'startDate' => $this->start_date,
                'cart_bank' => $this->cart,
                'Address' => $this->address ??null ,
                'national_code' => $this->national_code,
                'shaba' => $this->shaba,

                'is_active' => 1
            ]);

        $user = User::getOrCreateUserRecord($mobile,);

        NotificationService::welcomeNewUser($user);
        NotificationService::loginInfo($user);

        NotificationService::informAdminAboutNewAgricul($agricul);

        $this->redirectRoute('nAdmin.agricultures');
    }

    public function render()
    {
        return view('livewire.admin.forms.add-agricul', [

        ])
            ->layout('layouts.tailwind-admin');
    }

    protected function getRules(): array
    {
        return [
            'name' => 'required|string',
            'last_name' => 'required|string',
            'madrak' => 'required|string',
            'national_code' => ['nullable', 'national_code', 'unique:agriculs,national_code'],
//            'national_code' => [ 'national_code', 'unique:agriculs,national_code'],
//            'ssn' => 'required|string',
//            'address' => 'required|string',
            'cart' => 'required|string',
            'ostan' => 'required|numeric',
            'state' => 'required|string',
            'city' => 'required|numeric',
            'township' => 'required|numeric',
            'mobile' => 'required|mobile|unique:agriculs,Mobile',
        ];
    }
}
