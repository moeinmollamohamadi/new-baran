<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Hole;
use App\Models\WaterTest;
use Livewire\Component;

class EditWaterTest extends Component
{
    public $hole;
    public $nacl;
    public $tdh;
    public $ec;
    public $hid;
    public $description;
    public $watertest;

    public function mount()
    {


        $this->watertest = WaterTest::query()->where('id',request(['watertest_id']))->first();
        if (isset($this->watertest)){
            $this->hid=$this->watertest->hid;
            $this->hole = Hole::query()->where('id',$this->hid)->first();
            $this->ec=$this->watertest->ec;
            $this->tdh=$this->watertest->tdh;
            $this->description=$this->watertest->description;
            $this->nacl=$this->watertest->nacl;
        }else{
            $this->redirect(route('nAdmin.water-test'));
        }


    }
    protected function getRules(): array
    {
        $rules = [
            'hid' => 'required',
//            'ec' => 'string',
//            'nacl' => 'string',
//            'tdh' => 'string',
//            'description' => 'string',

        ];
        return $rules;
    }

    public function store()
    {
        $this->validate();

        $hole = Hole::query()->find($this->hid);
        if (isset($hole)){
            $hole->Quality=$this->ec;
            $hole->save();
        }

        $this->watertest->hid=$this->hid;
        $this->watertest->ec=$this->ec??null;
        $this->watertest->tdh=$this->tdh??null;
        $this->watertest->nacl=$this->nacl??null;
        $this->watertest->description=$this->description??null;
        $this->watertest->updated_at= now();
        $this->watertest->save();


        $this->redirect(route('nAdmin.water-test'));

    }

    public function render()
    {
        return view('livewire.admin.forms.edit-water-test')->layout('layouts.tailwind-admin');
    }
}
