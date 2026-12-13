<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Agent;
use App\Models\Agricul;
use App\Models\Agrihole;
use App\Models\Hole;
use App\Models\Owner;
use Livewire\Component;

class AddAppointmentAgricul extends Component
{
    public $agries = [];
    public $hole_id;
    public $search = '';

    protected $queryString = ['search'];


    public function mount()
    {

        if (request('hole_id'))
            $this->hole_id = request('hole_id');

        $agriculs = Agricul::query()->get();

        foreach ($agriculs as $i => $agricul)
                $this->agries[$i] = [
                    'id' => $agricul->id,
                    'name' => $agricul->getFullName(),
                    'mobile' => $agricul->Mobile,
                    'check' => false,
                ];


    }

    public function store()
    {
        $text=' عملیات انتصاب کارشناسان ';
        $sesson=false;
        foreach ($this->agries as $i => $agricul){
            if ($agricul['check']){
                $text.=$agricul['name'];
                $text.=' ، ';
                $sesson=true;

                $oldones = Agrihole::query()
                    ->where('agid', $agricul['id'])
                    ->pluck('hid')
                    ->toArray();

                array_push($oldones, $this->hole_id);

                $agri=Agricul::query()->find($agricul['id']);
                $agri->updateHoles($oldones);
                $agricul['check']=false;
            }
        }
        if ($sesson){
            $hole=Hole::query()->find($this->hole_id);
            $text.='به ایستگاه ';
            $text.=$hole->Name;
            $text.='با موفقیت انجام شد.';
            session()->flash('accepted', $text);

        }

    }

    public function render()
    {

        if ($this->search)
        {
            $search=$this->search;
            // فیلتر کردن آرایه بر اساس نام
            $agricultures = array_filter($this->agries, function ($agriculture) use ($search) {
                return stripos($agriculture['name'], $search) !== false;
            });

        }else{
            $agricultures=$this->agries;
        }


        return view('livewire.admin.forms.add-appointment-agricul',[
            'holes'=>Hole::query()->get(),
            'agricultures'=>$agricultures,
        ])
            ->layout('layouts.tailwind-admin');
    }
}
