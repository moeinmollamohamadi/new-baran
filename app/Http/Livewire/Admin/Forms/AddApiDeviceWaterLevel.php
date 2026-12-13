<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\ApiWaterLevel;
use App\Models\CopmpanyApi;
use App\Models\CopmpanyHoles;
use App\Models\DevicesWaterLevel;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\OwnerWaterLevel;
use Livewire\Component;

class AddApiDeviceWaterLevel extends Component
{
    public $apii = [];
    public $hole_id;
    public $device;
    public $hole;
    public $search = '';

    protected $queryString = ['search'];


    public function mount()
    {
        $this->device=DevicesWaterLevel::query()->find(request('water_level_id'));

        if (request('water_level_id')){
            $this->hole_id = $this->device->hole_id;
            $this->hole = Hole::query()->find($this->hole_id);

            $company_ides=CopmpanyHoles::query()
                ->where('hole_id',$this->hole_id)
                ->pluck('company_id')
                ->toArray();

            $apis=CopmpanyApi::query()->whereIn('id',$company_ides)->get();

            foreach ($apis as $i => $api){
                $check=ApiWaterLevel::query()
                    ->where('company_id',$api->id)
                    ->where('device_id',$this->device->id)
                    ->count();

                $this->apii[$i] = [
                    'id' => $api->id,
                    'name' => $api->name,
                    'contact_name' => $api->contact_name,
                    'mobile' => $api->contact_mobile,
                    'check' => $check,
                    'def' => $check,
                ];

            }

        }
        else
        {
            $this->redirectRoute('nAdmin.devices-water-level');
        }



    }

    public function store()
    {
        $text=' عملیات انتصاب همکار ';
        $text2=' عملیات حذف همکار ';
        $sesson=false;
        $sesson2=false;
        foreach ($this->apii as  $ap){
            if ($ap['check']&&!$ap['def']){
                $text.=$ap['name'];
                $text.=' ، ';
                $sesson=true;

                $check=ApiWaterLevel::query()
                    ->where('company_id',$ap['id'])
                    ->where('device_id',$this->device->id)
                    ->count();
                if (!$check){
                    ApiWaterLevel::query()->create([
                        'company_id'=>$ap['id'],
                        'device_id'=>$this->device->id,
                        'updated_at'=>now(),
                        'created_at'=>now(),
                    ]);

                    $ap['check']=false;

                }
            }
            elseif (!$ap['check']&&$ap['def']){
                $text2.=$ap['name'];
                $text2.=' ، ';
                $sesson2=true;
                ApiWaterLevel::query()
                    ->where('company_id',$ap['id'])
                    ->where('device_id',$this->device->id)
                    ->delete();
            }
        }
        if ($sesson){

            $text.='به دستگاه ';
            $text.=$this->device->name;
            $text.=' با موفقیت انجام شد. ';
            session()->flash('accepted', $text);

        }
        if ($sesson2){

            $text2.='به دستگاه ';
            $text2.=$this->device->name;
            $text2.=' با موفقیت انجام شد. ';
            session()->flash('rejected', $text2);

        }

    }

    public function render()
    {

        if ($this->search)
        {
            $search=$this->search;
            // فیلتر کردن آرایه بر اساس نام
            $apis = array_filter($this->apii, function ($apiis) use ($search) {
                return stripos($apiis['name'], $search) !== false;
            });

        }else{
            $apis=$this->apii;
        }
        return view('livewire.admin.forms.add-api-device-water-level',[
            'holes'=>Hole::query()->get(),
            'apis'=>$apis,
        ])
            ->layout('layouts.tailwind-admin');
    }
}
