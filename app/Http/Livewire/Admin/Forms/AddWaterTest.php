<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Hole;
use Livewire\Component;

class AddWaterTest extends Component
{
    public $hole=null;
    public $nacl=null;
    public $tdh=null;
    public $ec=null;
    public $hid=null;
    public $description=null;

    public function mount()
    {

        $this->hole = Hole::query()->where('id',request(['hid']))->first();

        if (isset($this->hole))
            $this->hid=$this->hole->id;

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

        \App\Models\WaterTest::query()
            ->create([
                'hid' => $this->hid,
                'ec' => $this->ec,
                'nacl' => $this->nacl,
                'tdh' => $this->tdh,
                'description' => $this->description??null,
                'updated_at' => now(),
                'created_at' => now(),
            ]);


        $this->redirect(route('nAdmin.water-test'));

    }


    public function render()
    {

        return view('livewire.admin.forms.add-water-test')->layout('layouts.tailwind-admin');
    }
}
