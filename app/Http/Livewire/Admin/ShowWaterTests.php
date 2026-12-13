<?php

namespace App\Http\Livewire\Admin;

use App\Models\Hole;
use App\Models\WaterTest;
use Livewire\Component;

class ShowWaterTests extends Component
{
    public $hole;
    public $search = '';
    public $hid = null;


    public function mount( )
    {
        $this->hole = Hole::query()->where('id',request(['hid']))->first();

        if (isset($this->hole))
            $this->hid=$this->hole->id;


    }

    public function delete(WaterTest $water_test)
    {
        $water_test->delete();
    }

    public function render()
    {
        $water_tests=WaterTest::query()
            ->orderBy('updated_at', 'desc');



        if ($this->hid) {
            $water_tests
                ->where('hid', $this->hid);
        }

        $this->hole = Hole::query()->find($this->hid);

        return view('livewire.admin.show-water-tests',['water_tests'=>$water_tests->get()])
            ->layout('layouts.tailwind-admin');
    }
}
