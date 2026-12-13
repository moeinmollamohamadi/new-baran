<?php

namespace App\Http\Livewire\Admin\Forms;

use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Models\DevicesControlPump;
use App\Models\DevicesSoilmoisture;
use App\Models\DeviceType;
use App\Models\Hole;
use Livewire\Component;

class AddDeviceControlPump extends Component
{
    public $number = '';
    public $place = '';
    public $birthday = '';
    public $type = 0;
    public $type_name ;
    public $hole_id=0;
    public $holes=0;
    public $sim_number;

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

        $this->birthday = today()->toDateString();
        $this->dev_types=\App\Models\DeviceType::query()->where('control_pump',1)->get();
        $this->type = DeviceType::query()->where('control_pump',1)->value('id');
        $this->type_name = DeviceType::query()->where('control_pump',1)->value('name');
        $this->holes = \App\Models\Hole::query()->orderBy('id','desc')->get();

    }
    protected $rules = [

        'serial_number' => 'required|string|unique:devices_control_pump',
        'number' => 'required|string',
        'type' => 'required|numeric',
        'hole_id' => 'numeric|unique:devices_control_pump',
        //'sim_number' => 'required|mobile|unique:devices_control_pump',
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


        if ($this->hole_id)
        {
            $hole=Hole::query()->find($this->hole_id);
            if (isset($hole)){


            if (!$hole->HasDevice()&&$this->type == 11)
            {
                session()->flash('error', 'چاه  ' .$hole->Name.' انتخاب شده توسط شما فاقد ایستگاه میباشد لذافقط میتوانید از نوع kav.2.2.2 استفاده کنید.');
                //$this->sim_number=null;
                //$this->hole_id=0;
                $this->type = 12;

            }
            }
        }
        if ($this->type==12)
         $this->number='00';
        if ($this->type!=12&&$this->number==00)
            $this->number=null;



        $this->type_name=\App\Models\DeviceType::query()
            ->find($this->type)->name;

    }

    public function store()
    {
        $this->validate();

        $hole=Hole::query()->find($this->hole_id);

         if (isset($hole))
             if (!$hole->HasDevice){
                 $this->type=12;
             }


        if ($this->sim_number)
            $this->validate(['sim_number' => 'mobile',]);

        try {

            $ll = UTMtoLLConverter::convert($this->x, $this->y, $this->zn, $this->zl);

            $this->lat = $ll->getLat();
            $this->lon = $ll->getLong();

        } catch (TypeError $e) {}

        $controlpump=DevicesControlPump::query()->where('hole_id',$this->hole_id)->count();

        if (!$controlpump)
        {

            DevicesControlPump::query()
                ->create([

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
        return view('livewire.admin.forms.add-device-control-pump')->layout('layouts.tailwind-admin');
    }
}
