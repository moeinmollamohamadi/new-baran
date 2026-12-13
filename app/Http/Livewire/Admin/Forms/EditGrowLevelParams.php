<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Product;
use App\Models\ProductGrowLevel;
use Livewire\Component;

class EditGrowLevelParams extends Component
{
    public Product $product;
    public ProductGrowLevel $level;

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        $this->level->save();

        $this->redirectRoute('nAdmin.edit-product', $this->product);
    }

    public function render()
    {
        return view('livewire.admin.forms.edit-grow-level-params', [

        ]);
    }

    protected function getRules(): array
    {
        return [
            'level.title' => 'required|string',
            'level.gdd' => 'required|float',
            'level.kc' => 'required|float',
            'level.garmazadegi_temp' => 'nullable|float',
            'level.sarmazadegi_temp' => 'nullable|float',
            'level.sarmazadegi_10_temp' => 'nullable|float',
            'level.sarmazadegi_70_temp' => 'nullable|float',
            'level.wind_max' => 'nullable|float',
            'level.light_max' => 'nullable|float',
            'level.light_min' => 'nullable|float',
            'level.rotobat_max' => 'nullable|float',
            'level.air_rotobat_min' => 'nullable|float',
            'level.pressure_max' => 'nullable|float',
            'level.pressure_min' => 'nullable|float',
            'level.radiation_max' => 'nullable|float',
            'level.radiation_min' => 'nullable|float',
            'level.soil_rotobat_min' => 'nullable|float',
            'level.water_need_percent' => 'nullable|float',
            'level.temp_fluctuation_min' => 'nullable|float',
            'level.temp_fluctuation_max' => 'nullable|float',
            'level.is_harvest' => 'required',
            'level.state' => 'required',
        ];
    }
}
