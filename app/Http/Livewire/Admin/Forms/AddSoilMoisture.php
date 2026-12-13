<?php

namespace App\Http\Livewire\Admin\Forms;

use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Models\Device;
use App\Models\DevicesSoilmoisture;
use App\Models\DeviceType;
use Livewire\Component;

class AddSoilMoisture extends Component
{
    public $name = '';
    public $place = '';
    public $birthday = '';
    public $type = 0;
    public $type_name ;
    public $hole_id;
    public $holes;
    public $piece_id;
    public $pieces;
    public $sim_number;

    public $sim_charge = 0;
    public $vip = 0;
    public $dev_types ;
    public $serial_number ;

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
    public function mount()
    {

        $this->birthday = today()->toDateString();
        $this->dev_types=\App\Models\DeviceType::query()->where('rotobat_soil',1)->get();
        $this->type = DeviceType::query()->where('rotobat_soil',1)->value('id');
        $this->type_name = DeviceType::query()->where('rotobat_soil',1)->value('name');
        $this->holes = \App\Models\Hole::query()->get();

    }
    protected $rules = [

        'name' => 'required|string|unique:devices_soilmoisture',
        'type' => 'required|numeric',
        'piece_id' => 'required|numeric',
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
        $this->type_name=\App\Models\DeviceType::query()
            ->find($this->type)->name;
        $this->pieces=\App\Models\Piece::query()
            ->where('hole_id',$this->hole_id)->get();


    }

    public function store()
    {
        $this->validate();

        if ($this->sim_number)
            $this->validate(['sim_number' => 'mobile',]);

        try {

            $ll = UTMtoLLConverter::convert($this->x, $this->y, $this->zn, $this->zl);

            $this->lat = $ll->getLat();
            $this->lon = $ll->getLong();

        } catch (TypeError $e) {
        }

        $count_soilmoisture=DevicesSoilmoisture::query()->where('hole_id',$this->hole_id)->count();
        if ($count_soilmoisture<=100){
            DevicesSoilmoisture::query()
                ->create([

                    'piece_id' => $this->piece_id??null,
                    'hole_id' => $this->hole_id??null,
                    'name' => $this->name,
                    'place' => $this->place??null,
                    'serial_number' => $this->serial_number??null,
                    'type_id' => $this->type,
                    'is_configed' => $this->config,
                    'is_startup' => $this->startup,
                    'Installation_date' => $this->birthday,
                    'sim_number' => $this->sim_number,
                    'sim_charge' => $this->sim_charge,

                    'Lat' => $this->lat,
                    'vip' => $this->vip,
                    'Lan' => $this->lon,
                    'utmx' => $this->x,
                    'utmy' => $this->y,
                    'Zone' => $this->zn . $this->zl,
                    'updated_at' => now() ,
                    'created_at' => now() ,
                ]);

            $this->redirectRoute('nAdmin.devices-soil-moisture');

        }else{
            session()->flash('error', ' حداکثر تعداد رطوبت خاکی که به هر ایستگاه میتوانید انتساب دهید 100 عدد میباشد');

        }
    }

    public function render()
    {



        return view('livewire.admin.forms.add-soil-moisture')->layout('layouts.tailwind-admin');
    }
}
