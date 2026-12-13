<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Agricul;
use App\Models\Agrihole;
use App\Models\DevicesWaterLevel;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\OwnerWaterLevel;
use Livewire\Component;

class AddOwnerDeviceWaterLevel extends Component
{
    public $ownes = [];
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

            $owners = Owner::query()->where('hid',$this->hole_id)->get();

            foreach ($owners as $i => $owner){
                $check=OwnerWaterLevel::query()
                    ->where('owner_id',$owner->id)
                    ->where('device_id',$this->device->id)
                    ->count();

                $this->ownes[$i] = [
                    'id' => $owner->id,
                    'name' => $owner->getFullNameAttribute(),
                    'mobile' => $owner->Mobile1,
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
        $text=' عملیات انتصاب کشاورز ';
        $text2=' عملیات حذف کشاورز ';
        $sesson=false;
        $sesson2=false;
        foreach ($this->ownes as  $owne){
            if ($owne['check']&&!$owne['def']){
                $text.=$owne['name'];
                $text.=' ، ';
                $sesson=true;

                $check=OwnerWaterLevel::query()
                    ->where('owner_id',$owne['id'])
                    ->where('device_id',$this->device->id)
                    ->count();
                if (!$check){
                    OwnerWaterLevel::query()->create([
                        'owner_id'=>$owne['id'],
                        'device_id'=>$this->device->id,
                        'updated_at'=>now(),
                        'created_at'=>now(),
                    ]);

                    $owne['check']=false;

                }
            }
            elseif (!$owne['check']&&$owne['def']){
                $text2.=$owne['name'];
                $text2.=' ، ';
                $sesson2=true;
                OwnerWaterLevel::query()
                    ->where('owner_id',$owne['id'])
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
            $owners = array_filter($this->ownes, function ($owners) use ($search) {
                return stripos($owners['name'], $search) !== false;
            });

        }else{
            $owners=$this->ownes;
        }

        return view('livewire.admin.forms.add-owner-device-water-level',[
            'holes'=>Hole::query()->get(),
            'owners'=>$owners,
        ])
            ->layout('layouts.tailwind-admin');
    }
}
