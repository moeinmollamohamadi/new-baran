<?php

namespace App\Http\Livewire\Admin\Forms;

use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Models\Device;
use App\Models\DeviceType;
use Livewire\Component;
use TypeError;

class AddDevice extends Component
{
    public $code = '';
    public $place = '';
    public $giah = '';
    public $birthday = '';
    public $type = 0;
    public $charge = 0;

    public $startup = 0;
    public $config = 0;

    public $x = 401574;
    public $y = 3363930;
    public $lat = 0;
    public $lon = 0;
    public $zn = 40;
    public $zl = 'R';

    protected $listeners = [
        'setBirthDay',
        'requestDraw',
        'setHoleUtm',
    ];
    protected $rules = [

        'code' => 'required|unique:devices,code',
        'place' => 'required|string',
//        'giah' => 'required|string',
//        'charge' => 'required|numeric',
        'type' => 'required|numeric',

        'x' => 'required|numeric',
        'y' => 'required|numeric',
        'zn' => 'required|numeric',
        'zl' => 'required|string',
    ];

    public function mount()
    {
        $this->type = DeviceType::query()->value('id');
        $this->birthday = today()->toDateString();
    }

    public function setBirthDay($unix)
    {
        $this->birthday = date('Y-m-d', (int)substr($unix, 0, -3));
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

        $dev = Device::query()
            ->create([

                'code' => $this->code,
                'Place' => $this->place,
                'type_id' => $this->type,
                'IsConfiged' => $this->config,
                'c' => $this->startup,
                'Giah' => $this->giah??null,
                'Date' => $this->birthday,
                'Latest_Sim_Charge' => $this->charge??0,

                'Lat' => $this->lat,
                'Lan' => $this->lon,
                'utmx' => $this->x,
                'utmy' => $this->y,
                'Zone' => $this->zn . $this->zl,
            ]);

        $this->redirectRoute('nAdmin.devices');
    }

    public function render()
    {

        return view('livewire.admin.forms.add-device', [
            'dev_type'=>\App\Models\DeviceType::query()->where('data_loger',1)->get(),

        ])
            ->layout('layouts.tailwind-admin');
    }
}
