<?php

namespace App\Http\Livewire\Admin\Forms;

use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Models\City;
use App\Models\Hole;
use App\Models\Township;
use Illuminate\Validation\Rule;
use Livewire\Component;
use MatanYadaev\EloquentSpatial\Objects\Point;
use TypeError;

class AddHole extends Component
{
    public $hid = 0;
    public $HasDevice = 1;
    public $sahrayi = 0;
    public $ostan = 34;
    public $city = 8;
    public $state = 'کرمان';
    public $township = 47;
    public $dang = 9;
    public $count_owners = 1;

    public $x = 401574;
    public $y = 3363930;

    public $lat = 0;
    public $lon = 0;

    public $zn = 40;
    public $zl = 'R';

    public $mobile = '';
    public $name = '';
    public $district = '';

    protected $listeners = [
        'requestDraw',
        'setHoleUtm',
    ];

    public function mount()
    {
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

    public function getRules()
    {
        return [

/*            'hid' => ['required', 'numeric', Rule::unique('holes', 'id')],*/
            'sahrayi' => ['required', 'numeric', Rule::unique('holes', 'Number_Sahrayi')],

            'name' => ['required', 'string', Rule::unique('holes', 'Name')],
            'mobile' => ['required', 'mobile', Rule::unique('holes', 'HoleMobile')],

            'dang' => 'required|numeric|min:6|max:20',
            'count_owners' => 'required|numeric',
            'ostan' => 'required|numeric',
            'city' => 'required|numeric',

            'x' => 'required|numeric',
            'y' => 'required|numeric',
            'zn' => 'required|numeric',
            'zl' => 'required|string',
            'district' => 'required|string',
        ];
    }

    public function setHoleUtm($x, $y, $zl, $zn)
    {
        $this->x = $x;
        $this->y = $y;
        $this->zl = $zl;
        $this->zn = $zn;

        $this->requestDraw();
        $this->validate();
    }

    public function requestDraw($sender = '')
    {
        try {

            $ll = UTMtoLLConverter::convert($this->x, $this->y, $this->zn, $this->zl);

            $this->lat = $ll->getLat();
            $this->lon = $ll->getLong();

            $this->emit('reDrawMap', [

                'lat' => $ll->getLat(),
                'lon' => $ll->getLong(),
            ]);
        } catch (TypeError $e) {
        }
    }

    public function updated()
    {
        $this->requestDraw();
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        try {

            $ll = UTMtoLLConverter::convert($this->x, $this->y, $this->zn, $this->zl);

            $this->lat = $ll->getLat();
            $this->lon = $ll->getLong();

        } catch (TypeError $e) {
        }

//        dd($this);

        $hole = Hole::query()->create([

//            'id' => $this->hid,
            'Number_Sahrayi' => $this->sahrayi,
            'Name' => $this->name,
            'District' => $this->district,

            'HoleMobile' => $this->mobile,
            'City' => $this->city,
            'Ostan' => $this->ostan,
            'Dang' => $this->dang,
            'township_id' => $this->township,

            'StaticOwner' => $this->count_owners,
            'HasDevice' => $this->HasDevice??1,

            'GpsX' => $this->x,
            'GpsY' => $this->y,
            'Zone' => $this->zn . $this->zl,

            'lat' => $this->lat,
            'lon' => $this->lon,

            'location' => new Point($this->lat, $this->lon)
        ]);

        //todo sms?!

        $this->redirect(route('nAdmin.show-hole', $hole));
    }

    public function render()
    {
        return view('livewire.admin.forms.add-hole')
            ->layout('layouts.tailwind-admin');
    }
}
