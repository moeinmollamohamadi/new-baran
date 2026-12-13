<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Product;
use App\Models\ProductGrowLevel;
use Livewire\Component;

class AddGrowLevel extends Component
{
    public string $title = '';

    public float $gdd = 100;
    public float $kc = 1;

    public float $sarmazadegi_temp = -4;
    public float $garmazadegi_temp = 37;

    public float $light_max = 4000;
    public float $rotobat_max = 60;


    public bool $is_harvest = false;

    public $sarmazadegi_10_temp = null;
    public $sarmazadegi_70_temp = null;
    public $wind_max = null;
    public $light_min = null;
    public $air_rotobat_min = null;
    public $pressure_max = null;
    public $pressure_min = null;
    public $radiation_max = null;
    public $radiation_min = null;
    public $soil_rotobat_min = null;
    public $water_need_percent = null;
    public $temp_fluctuation_min = null;
    public $temp_fluctuation_max = null;
    public $state = 0;


    public $product;

    public function mount(Product $product)
    {
        $this->product = $product;

    }

    public function updated()
    {
        if ($this->title == "خواب زمستانی") $this->gdd = 9999;

        $this->validate();
    }

    public function store()
    {
        $this->validate();
        $check = ProductGrowLevel::query()
            ->where('title', $this->title)
            ->where('product_id', $this->product->id)
            ->first();
        if (!$check) {
            $level = ProductGrowLevel::query()
                ->create([

                    'title' => $this->title,
                    'product_id' => $this->product->id,
                    'gdd' => $this->gdd,
                    'kc' => $this->kc,
                    'sarmazadegi_temp' => $this->sarmazadegi_temp,
                    'garmazadegi_temp' => $this->garmazadegi_temp,
                    'light_max' => $this->light_max,
                    'rotobat_max' => $this->rotobat_max,
                    'is_harvest' => $this->is_harvest,

                    'sarmazadegi_10_temp' => $this->sarmazadegi_10_temp,
                    'sarmazadegi_70_temp' => $this->sarmazadegi_70_temp,
                    'temp_fluctuation_max' => $this->temp_fluctuation_max,
                    '$temp_fluctuation_min' => $this->temp_fluctuation_min,
                    'water_need_percent' => $this->water_need_percent,
                    'radiation_min' => $this->radiation_min,
                    'radiation_max' => $this->radiation_max,
                    'pressure_min' => $this->pressure_min,
                    'pressure_max' => $this->pressure_max,
                    'air_rotobat_min' => $this->air_rotobat_min,
                    'light_min' => $this->light_min,
                    'wind_max' => $this->wind_max,
                    'state' => $this->state,
                ]);
            $this->redirectRoute('nAdmin.edit-product', ['product' => $this->product]);

        } else {
            session()->flash('error', 'مرحله رشدی با همین عنوان قبلا برای این محصول ثبت شده است.');

        }

        DB::beginTransaction();

        $levels = ProductGrowLevel::query()
            ->where('product_id', $this->product->id)
            ->orderBy('sum_gdd')
            ->get();

        $sum = 0;

        foreach ($levels as $level) {

            $sum += $level->gdd;

            $level->sum_gdd = $sum;
            $level->save();
        }

        DB::commit();
    }

    public function render()
    {
        return view('livewire.admin.forms.add-grow-level', [

        ])
            ->layout('layouts.tailwind-admin');
    }

    protected function getRules(): array
    {
        return [
            'title' => 'required|string',

            'gdd' => 'required|float|gt:0',
            'kc' => 'required|float',

            'sarmazadegi_temp' => 'required|float',
            'garmazadegi_temp' => 'required|float',

            'light_max' => 'required|float',
            'rotobat_max' => 'required|float',

            'sarmazadegi_10_temp' => 'nullable|float',
            'sarmazadegi_70_temp' => 'nullable|float',
            'wind_max' => 'nullable|float',
            'light_min' => 'nullable|float',
            'air_rotobat_min' => 'nullable|float',
            'pressure_max' => 'nullable|float',
            'pressure_min' => 'nullable|float',
            'radiation_max' => 'nullable|float',
            'radiation_min' => 'nullable|float',
            'soil_rotobat_min' => 'nullable|float',
            'water_need_percent' => 'nullable|float',
            'temp_fluctuation_min' => 'nullable|float',
            'temp_fluctuation_max' => 'nullable|float',
            'is_harvest' => 'required',
            'state' => 'required',

        ];
    }
}