<?php

namespace App\Http\Livewire\Admin;

use App\Models\Hole;
use App\Models\WaterTest;
use Livewire\Component;

class PrintWaterTest extends Component
{
    public $hole;
    public $water_test;
    public $search = '';
    public $hid = null;


    public function mount()
    {

        $this->water_test = WaterTest::query()->where('id',request(['watertest_id']))->first();
        if (!isset($this->water_test))
            $this->redirect(route('nAdmin.water-test'));

    }

    public function render()
    {

        $this->hole=Hole::query()->find($this->water_test->hid);

        return view('livewire.admin.print-water-test',['watertest'=>$this->water_test])
            ->layout('layouts.base');
    }
}
