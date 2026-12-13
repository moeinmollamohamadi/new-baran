<?php

namespace App\Http\Livewire\Admin\Forms;

use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Models\DevicesControlPump;
use App\Models\DevicesSoilmoisture;
use App\Models\DeviceType;
use App\Models\Hole;
use Carbon\Carbon;
use Livewire\Component;

class
EditDeviceControlPump extends Component
{
    public $number = '';
    public $place = '';
    public $birthday = '';
    public $type = 0;
    public $type_name ;
    public $hole_id;
    public $holes;
    public $sim_number;
    public $device;

    public $sim_charge = 0;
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

        $this->device=DevicesControlPump::query()->find(request('pump_id'));
        if ($this->device){
            $this->hole_id=$this->device->hole_id;
            $this->number=$this->device->number;
            $this->type=$this->device->type_id;
            $this->type_name = DeviceType::query()->find($this->device->type_id)->name;
            $this->place=$this->device->place;
            $this->startup=$this->device->is_startup;
            $this->config=$this->device->is_configed;
            $this->serial_number=$this->device->serial_number;

            $this->sim_number=$this->device->sim_number;
            $this->sim_charge=$this->device->sim_charge;
            $this->birthday=Carbon::parse($this->device->installation_date)->toDateString() ?? today()->toDateString();

            $this->lat=$this->device->lat;
            $this->lon=$this->device->lan;
            $this->x=$this->device->utmx;
            $this->y=$this->device->utmy;
            $this->zn=preg_replace("/[^0-9]/", '', $this->device->zone);
            $this->zl=explode($this->zn,  $this->device->zone);
            $this->zl=$this->zl[1];

            $this->holes = \App\Models\Hole::query()->get();

            $this->dev_types=\App\Models\DeviceType::query()->where('control_pump',1)->get();

        }else{
            $this->redirectRoute('nAdmin.devices-control-pump');
        }

    }
    protected $rules = [

        'serial_number' => 'required|string',
        'number' => 'required|string',
        'type' => 'required|numeric',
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

        if (isset($this->hole_id))
        {
            $hole=Hole::query()->find($this->hole_id);
            if (!$hole->HasDevice()&&$this->type == 11)
            {
                $this->type = 12;
                session()->flash('error', 'چاه انتخاب شده توسط شما فاقد ایستگاه میباشد لذافقط میتوانید از نوع kav.2.2.2 استفاده کنید.');

            }
        }
        if ($this->type==12)
            $this->number='00';
        if ($this->type!=12&&$this->number==00)
            $this->number=null;


        $this->type_name=\App\Models\DeviceType::query()
            ->find($this->type)->name;

        if ($this->type='12')
            $this->number='00';

    }

    public function store()
    {
        $this->validate();

        $hole=Hole::query()->find($this->hole_id);

        if (!$hole->HasDevice){
            $this->validate(['sim_number' => 'mobile',]);
            $this->type=12;
        }

        if ($this->sim_number)
            $this->validate(['sim_number' => 'mobile',]);

        try {

            $ll = UTMtoLLConverter::convert($this->x, $this->y, $this->zn, $this->zl);

            $this->lat = $ll->getLat();
            $this->lon = $ll->getLong();

        } catch (TypeError $e) {}

        $controlpump=DevicesControlPump::query()
            ->where('id','!=',$this->device->id)
            ->where('hole_id',$this->hole_id)
            ->count();
        $number=DevicesControlPump::query()
            ->where('id','!=',$this->device->id)
            ->where('number',$this->number)
            ->count();
        $serial_number=DevicesControlPump::query()
            ->where('id','!=',$this->device->id)
            ->where('serial_number',$this->serial_number)
            ->count();
        if ($serial_number)
        {
            session()->flash('error', 'این سریال قبلا برای دستگاه دیگری ثبت شده است.');

        }elseif (!$controlpump)
        {
            if ($this->type='12')
                $this->number='00';

            $this->device->update([
                    'hole_id' => $this->hole_id??null,
                    'number' => $this->number,
                    'place' => $this->place??null,
                    'serial_number' => $this->serial_number,
                    'type_id' => $this->type,
                    'is_configed' => $this->config,
                    'is_startup' => $this->startup,
                    'installation_date' => $this->birthday,
                    'sim_number' => $this->sim_number,
                    'sim_charge' => $this->sim_charge,

                    'lat' => $this->lat,
                    'lan' => $this->lon,
                    'utmx' => $this->x,
                    'utmy' => $this->y,
                    'Zone' => $this->zn . $this->zl,
                    'updated_at' => now() ,
                    'created_at' => now() ,
                ]);

            $this->redirectRoute('nAdmin.devices-control-pump');

        }
        else{
            session()->flash('error', 'برای این چاه قبلا کنترل پمپ ثبت شده است.');

        }
    }

    public function render()
    {
        return view('livewire.admin.forms.edit-device-control-pump')->layout('layouts.tailwind-admin');
    }
}
