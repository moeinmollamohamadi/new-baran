<?php

namespace App\Http\Livewire\Admin\Forms;

use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Models\Device;
use App\Models\DevicesControlPump;
use Livewire\Component;
use TypeError;

class EditDeviceLocation extends Component
{

    public $place = '';
    public $device;
    public $hole;

    public $x = 401574;
    public $y = 3363930;
    public $lat = 0;
    public $lon = 0;
    public $zn ;
    public $zl;

    protected $listeners = [
        'requestDraw',
        'setHoleUtm',
    ];
    protected $rules = [

        'place' => 'required|string',

        'x' => 'required|numeric',
        'y' => 'required|numeric',
        'zn' => 'required|numeric',
        'zl' => 'required|string',
    ];

    public function mount(Device $device)
    {
        $this->device = $device;
        $this->hole = $this->device->hole;
        sscanf($this->device->zone, "%d%s", $this->zn, $this->zl);

        $this->lat = $this->device->Lat;
        $this->lon = $this->device->Lan;
        $this->x = $this->device->utmx;
        $this->y = $this->device->utmy;

        $this->place = $this->device->Place;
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

        $this->device->update([

                'Place' => $this->place,

                'Lat' => $this->lat,
                'Lan' => $this->lon,
                'utmx' => $this->x,
                'utmy' => $this->y,
                'zone' => $this->zn . $this->zl,

            ]);

        $this->redirectRoute('nAdmin.devices');
    }
}
