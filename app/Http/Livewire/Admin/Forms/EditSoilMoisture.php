<?php

namespace App\Http\Livewire\Admin\Forms;

use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Models\DevicesSoilmoisture;
use App\Models\DeviceType;
use Carbon\Carbon;
use Livewire\Component;

class EditSoilMoisture extends Component
{
    public $device ;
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

    public $x ;
    public $y ;
    public $lat ;
    public $lon;
    public $zn ;
    public $zl ;

    protected $listeners = [
        'setBirthDay',
        'requestDraw',
        'setHoleUtm',
    ];
    public function mount()
    {


        $this->device=DevicesSoilmoisture::query()->find(request('device_id'));
        if ($this->device){
            $this->hole_id=$this->device->hole_id;
            $this->piece_id=$this->device->piece_id;
            $this->name=$this->device->name;
            $this->type=$this->device->type_id;
            $this->type_name = DeviceType::query()->find($this->device->type_id)->name;
            $this->place=$this->device->place;
            $this->startup=$this->device->is_startup;
            $this->config=$this->device->is_configed;
            $this->serial_number=$this->device->serial_number;

            $this->sim_number=$this->device->sim_number;
            $this->sim_charge=$this->device->sim_charge;
            $this->birthday=Carbon::parse($this->device->Installation_date)->toDateString() ?? today()->toDateString();

            $this->lat=$this->device->Lat;
            $this->vip=$this->device->vip;
            $this->lon=$this->device->Lan;
            $this->x=$this->device->utmx;
            $this->y=$this->device->utmy;
            $this->zn=preg_replace("/[^0-9]/", '', $this->device->zone);
            $this->zl=explode($this->zn,  $this->device->zone);
            $this->zl=$this->zl[1];

            $this->pieces=\App\Models\Piece::query()
                ->where('hole_id',$this->hole_id)->get();

            $this->holes = \App\Models\Hole::query()->get();


            $this->dev_types=\App\Models\DeviceType::query()->where('rotobat_soil',1)->get();

        }else{
            $this->redirectRoute('nAdmin.devices-soil-moisture');
        }
    }
    protected $rules = [

        'name' => 'required',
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

        $this->device->update([

                'piece_id' => $this->piece_id??null,
                'hole_id' => $this->hole_id??null,
                'serial_number' => $this->serial_number??null,
                'name' => $this->name,
                'place' => $this->place??null,
                'type_id' => $this->type,
                'is_configed' => $this->config,
                'is_startup' => $this->startup,
                'Installation_date' => $this->birthday,
                'sim_number' => $this->sim_number,
                'sim_charge' => $this->sim_charge,
                'vip' => $this->vip,
                'Lat' => $this->lat,
                'Lan' => $this->lon,
                'utmx' => $this->x,
                'utmy' => $this->y,
                'zone' => $this->zn . $this->zl,
                'updated_at' => now() ,
            ]);

        $this->redirectRoute('nAdmin.devices-soil-moisture');
        }else{
            session()->flash('error', ' حداکثر تعداد رطوبت خاکی که به هر ایستگاه میتوانید انتساب دهید 100 عدد میباشد');

        }

    }

    public function render()
    {
        return view('livewire.admin.forms.edit-soil-moisture')->layout('layouts.tailwind-admin');
    }
}
