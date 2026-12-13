<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\City;
use App\Models\Hole;
use App\Models\Township;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class EditHole extends Component
{
    use WithPagination;

    public $hole;

    public $hid = 0;
    public $HasDevice = 1;
    public $sahrayi = 0;
    public $ostan = 34;
    public $city = 8;

    public $state = 'کرمان';
    public $township = 47;

    public $dang = 6;
    public $count_owners = 1;
    public $mobile = '';
    public $name;
    public $district = '';
    public $address = '';

    public function mount(Hole $hole)
    {
        $this->hole = $hole;
        $this->hid = $hole->id;
        $this->HasDevice = $hole->HasDevice;
        $this->sahrayi = $hole->Number_Sahrayi;

        $this->name = $hole->Name;
        $this->district = $hole->District;
        $this->address = $hole->AddressHole;
        $this->ostan = $hole->Ostan ?? 34;
        $this->city = $hole->City ?? 8;
        $this->dang = $hole->Dang ?? 6;
        $this->count_owners = $hole->StaticOwner ?? 1;
        $this->mobile = $hole->HoleMobile;
        $this->township = $hole->township_id ?? 47;
        $this->state = Township::query()->find($this->township)['state'];
    }

    public function getRules()
    {
        return [

            'hid' => ['required', 'numeric', Rule::unique('holes', 'id')->ignore($this->hole ? $this->hole->id : 0)],
            'sahrayi' => ['required', 'numeric', Rule::unique('holes', 'Number_Sahrayi')->ignore($this->hole ? $this->hole->id : 0)],

            'name' => ['required', 'string'],
            'mobile' => ['required', 'mobile', Rule::unique('holes', 'HoleMobile')->ignore($this->hole ? $this->hole->id : 0)],

            'dang' => 'required|numeric|min:6|max:20',
            'count_owners' => 'required|numeric',
            'ostan' => 'required|numeric',
            'city' => 'required|numeric',
            'township' => 'required|numeric',
            'address' => 'nullable|string',
            'state' => 'string',
        ];
    }

    public function updated()
    {
        $this->validate();
    }

    public function updatedState($state)
    {
        $this->township = Township::query()->where('state', $state)->value('id');
    }

    public function updatedOstan($ostan)
    {
        $this->city = City::query()->where('Ostan', $ostan)->value('City');
    }

    public function store()
    {
        $this->validate();

        $this->hole->update([

            'id' => $this->hid,
            'Number_Sahrayi' => $this->sahrayi,
            'HasDevice' => $this->HasDevice??1,
            'Name' => $this->name,
            'District' => $this->district,
            'HoleMobile' => $this->mobile,
            'City' => $this->city,
            'Ostan' => $this->ostan,
            'Dang' => $this->dang,
            'StaticOwner' => $this->count_owners,
            'AddressHole' => $this->address,
            'township_id' => $this->township,
        ]);

        $this->hole->refresh();
        //todo sms?!

        $this->emitSelf('saved');
    }
}
