<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Agricul;
use App\Models\City;
use App\Models\Township;
use Carbon\Carbon;
use Livewire\Component;

class EditAgricul extends Component
{
    public $name = '';
    public $last_name = '';
    public $madrak = '';
    public $mobile = '';
    public $address = '';
    public $ssn = '';
    public $cart = '';
    public $start_date = '';
    public $ostan = 34;
    public $state = 'کرمان';
    public $city = 8;
    public $township = 47;
    public $gender = 0;
    public $national_code = '';
    public $shaba = '';

    public $agricul;

    protected $listeners = ['setStartDate'];

    public function mount(Agricul $agricul)
    {
        $this->agricul = $agricul;

        $this->name = $agricul->Name;
        $this->last_name = $agricul->Lname;
        $this->madrak = $agricul->Madrak;
        $this->mobile = $agricul->Mobile;
        $this->address = $agricul->Address;
        $this->ssn = $agricul->SSN;
        $this->national_code = $agricul->national_code;
        $this->cart = $agricul->cart_bank;
        $this->ostan = $agricul->Ostan ?? 34;
        $this->city = $agricul->City ?? 8;
        $this->gender = $agricul->Sex;
        $this->shaba = $agricul->shaba;

        $this->start_date = Carbon::parse($agricul->startDate)->toDateString() ?? today()->toDateString();
        $this->township = $agricul->township_id ?? 47;
        $this->state = Township::query()->find($this->township)['state'] ?? 'کرمان';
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
        if ($this->agricul->getHolesId() && $this->agricul->Mobile) {
            $code = '6037' . ' ' . random_int(1000, 9999)
                . ' ' .
                $this->agricul->getHolesId()[0]['hid']
                . ' ' .
                substr($this->agricul->Mobile, 7, 11);
        }


        $this->agricul->update([

            'Name' => $this->name,
            'Lname' => $this->last_name,
            'Mobile' => $this->mobile,
            'City' => $this->city,
            'Ostan' => $this->ostan,
            'township_id' => $this->township,
            'SSN' => $this->ssn,
            'Sex' => $this->gender,
            'Madrak' => $this->madrak,
            'startDate' => $this->start_date,
            'cart_bank' => $this->cart,
            'Address' => $this->address,
            'national_code' => $this->national_code,
            'center_code' => $code,
            'shaba' => $this->shaba ?? null,

            'is_active' => 1
        ]);

        $this->redirectRoute('nAdmin.agricultures');
    }

    public function render()
    {
        return view('livewire.admin.forms.edit-agricul', [

        ])
            ->layout('layouts.tailwind-admin');
    }

    protected function getRules(): array
    {
        return [
            'name' => 'required|string',
            'last_name' => 'required|string',
            'madrak' => 'required|string',
            'ssn' => 'nullable|string',
            'address' => 'required|string',
            'cart' => 'required|string',
            'ostan' => 'required|numeric',
            'state' => 'required|string',
            'city' => 'required|numeric',
            'township' => 'required|numeric',
            'mobile' => 'required|mobile',
            'national_code' => ['nullable', 'national_code'],

        ];
    }
}
