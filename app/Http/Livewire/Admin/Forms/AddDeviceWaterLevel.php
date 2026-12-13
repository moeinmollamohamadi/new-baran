<?php

namespace App\Http\Livewire\Admin\Forms;

use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Models\DevicesSoilmoisture;
use App\Models\DevicesWaterLevel;
use App\Models\DeviceType;
use Livewire\Component;

class AddDeviceWaterLevel extends Component
{
    public $name = '';
    public $place = '';
    public $birthday = '';
    public $type ;

    public $hole_id;
    public $holes;

    public $sim_number;
    public $big_length;
    public $big_width;
    public $small_length;
    public $small_width;
    public $length;
    public $width;
    public $depth;

    public $sim_charge = 0;
    public $distance = 0;
    public $dev_types ;
    public $number ;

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
    public function mount()
    {

        $this->birthday = today()->toDateString();
//        $this->dev_types=\App\Models\DeviceType::query()->where('Water_Level',1)->get();
        $this->holes = \App\Models\Hole::query()->get();

    }
    protected $rules = [

        'name' => 'required|string|unique:device_water_level',
        'number' => 'required|string|unique:device_water_level',
        'type' => 'required|numeric',
        'distance' => 'required|numeric',
        'sim_number' => 'required|mobile|unique:device_water_level',
        'hole_id' => 'required|numeric',
        'x' => 'required|numeric',
        'y' => 'required|numeric',
        'zn' => 'required|numeric',
        'zl' => 'required|string',
    ];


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
//        $this->validate();


    }

    public function store()
    {
        $this->validate();

        if ($this->type==1){
            $this->validate([
                'length' => 'required|numeric',
                'width' => 'required|numeric',
                'depth' => 'required|numeric',
                ]);
            $this->big_length=0;
            $this->big_width=0;
            $this->small_length=0;
            $this->small_width=0;

        }elseif ($this->type==2){
            $this->validate([
                'big_length' => 'required|numeric',
                'big_width' => 'required|numeric',
                'small_length' => 'required|numeric',
                'small_width' => 'required|numeric',
                'depth' => 'required|numeric',
            ]);
            $this->width=0;
            $this->length=0;

        }


        try {

            $ll = UTMtoLLConverter::convert($this->x, $this->y, $this->zn, $this->zl);

            $this->lat = $ll->getLat();
            $this->lon = $ll->getLong();

        } catch (TypeError $e) {
        }

            $device=DevicesWaterLevel::query()
                ->create([
                    'hole_id' => $this->hole_id??null,
                    'name' => $this->name,
                    'place' => $this->place??null,
                    'number' => $this->number??null,
                    'type' => $this->type,
                    'Installation_date' => $this->birthday,
                    'sim_number' => $this->sim_number,
                    'sim_charge' => $this->sim_charge,

                    'big_width' => $this->big_width??null,
                    'big_length' => $this->big_length??null,
                    'small_width' => $this->small_width??null,
                    'small_length' => $this->small_length??null,
                    'depth' => $this->depth??null,
                    'length' => $this->length??null,
                    'width' => $this->width??null,

                    'distance' => $this->distance??0,
                    'Lat' => $this->lat,
                    'Lan' => $this->lon,
                    'utmx' => $this->x,
                    'utmy' => $this->y,
                    'Zone' => $this->zn . $this->zl,
                    'updated_at' => now() ,
                    'created_at' => now() ,
                ]);
                $device->update([
                    'volume' => $device->CalculateVolume(0)??0,
                ]);

            $this->redirectRoute('nAdmin.devices-water-level');

    }


    public function render()
    {
        return view('livewire.admin.forms.add-device-water-level')->layout('layouts.tailwind-admin');
    }
}
