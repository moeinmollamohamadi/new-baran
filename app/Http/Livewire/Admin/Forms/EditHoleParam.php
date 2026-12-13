<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Agent;
use App\Models\Device;
use App\Models\Hole;
use Kavoshgaran\Notification\NotificationMaker;
use Livewire\Component;
use Livewire\WithPagination;

class EditHoleParam extends Component
{
    use WithPagination;

    public $hole;

    public $agent = 0;
    public $device = 0;

    public $abdehi = 5;
    public $unit_price = 5;
    public $eshteghal = 5;
    public $bargh = 5;

    public $zarar = 5;
    public $depth = 5;
    public $area = 5;
    public $quality = 5;
    public $m2_price = 5;
    public $water_level = 5;


    public $searchDevice = '';
    public $searchAgent = '';

    public function mount(Hole $hole)
    {
        $this->hole = $hole;

        if ($hole->Agent_id && Agent::query()->find($hole->Agent_id)) $this->agent = $hole->Agent_id ?? 0;
        if ($hole->Dev_Id && Device::query()->find($hole->Dev_Id)) $this->device = $hole->Dev_Id ?? 0;

        $this->abdehi = $hole->AbdehiParvaneh;
        $this->zarar = $hole->ZararOff;
        $this->unit_price = $hole->UnitPrice;
        $this->depth = $hole->HoleDepth;
        $this->area = $hole->CultivatedArea;
        $this->quality = $hole->Quality;
        $this->eshteghal = $hole->Eshteghal_Nafar;
        $this->m2_price = $hole->Value_m2;
        $this->bargh = $hole->Shomare_bargh;
        $this->water_level = $hole->WaterLvl;
    }

    public function getRules()
    {
        return [

            'zarar' => 'nullable|regex:/^\d+(\.\d+)?$/',
            'eshteghal' => 'nullable|integer',
            'unit_price' => 'nullable|integer',
            'bargh' => 'nullable|integer',
            'm2_price' => 'nullable|regex:/^\d+(\.\d+)?$/',
            'abdehi' => 'nullable|regex:/^\d+(\.\d+)?$/',
            'depth' => 'nullable|regex:/^\d+(\.\d+)?$/',
            'area' => 'nullable|regex:/^\d+(\.\d+)?$/',
            'quality' => 'nullable|regex:/^\d+(\.\d+)?$/',
            'water_level' => 'nullable|regex:/^\d+(\.\d+)?$/',
        ];
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        $this->hole->update([

            'WaterLvl' => $this->water_level,

            'AbdehiParvaneh' => $this->abdehi,
            'ZararOff' => $this->zarar,
            'UnitPrice' => $this->unit_price,
            'HoleDepth' => $this->depth,
            'CultivatedArea' => $this->area,
            'Quality' => $this->quality,
            'Value_m2' => $this->m2_price,
            'Eshteghal_Nafar' => $this->eshteghal,

            'Shomare_bargh' => $this->bargh,

        ]);

        $this->emitSelf('saved');
    }

    public function setDevice($id)
    {
        $this->device = ($this->device == $id ? 0 : $id);

        $this->hole->update([

            'Dev_Id' => $this->device ?: null,
        ]);

        Device::query()
            ->where('id', $id)
            ->update([
                'Serial' => $this->getDeviceSerial(),
            ]);

        $this->hole->refresh();
    }

    private function getDeviceSerial()
    {

        $city = $this->hole->City;
        $ostan = $this->hole->Ostan;
        $sahrayi = $this->hole->Number_Sahrayi;

        $serial = Device::query()->max('id') + 1;

        $serial .= "$city$ostan$sahrayi";

        return "626" . $serial;
    }

    public function setAgent($id)
    {
        $this->agent = ($this->agent == $id ? 0 : $id);

        $this->hole->update([

            'Agent_id' => $this->agent ?: null,
        ]);

        $agent = Agent::query()->find($this->agent);

        if ($agent) {
            foreach ($this->hole->owners as $owner)
                NotificationMaker::make($owner->user->id, 2042, "{$agent->name} متصدی ایستگاه {$this->hole->Name} شد.")->register();
            NotificationMaker::make($agent->user->id, 2043, "شما متصدی ایستگاه {$this->hole->Name} شدید.")->register();
        }

        $this->hole->refresh();
    }

    public function render()
    {

        $devices = Device::query();

        if (!empty($this->searchDevice)) {
            $devices
                ->where('Serial', 'like', "%$this->searchDevice%")
                ->orWhere('code', 'like', "%$this->searchDevice%");
        }

        $agents = Agent::query();

        if (!empty($this->searchAgent)) {
            $agents
                ->where('Name_Lname', 'like', "%$this->searchAgent%")
                ->orWhere('Mobile', 'like', "%$this->searchAgent%")
                ->orWhere('MelliCode', 'like', "%$this->searchAgent%");
        }

        return view('livewire.admin.forms.edit-hole-param', [

            'devices' => $devices->limit(5)->get(),
            'agents' => $agents->limit(5)->get(),
        ]);
    }
}
