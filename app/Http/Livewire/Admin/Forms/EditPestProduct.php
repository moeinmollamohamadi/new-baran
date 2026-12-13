<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Pest;
use App\Models\Product;
use Livewire\Component;

class EditPestProduct extends Component
{
    public Pest $pest;
    public Product $product;
    // required sum ggd for each peak's, 1000 default to prevent false alarm
    public float $peak_1 = 1000;
    public float $peak_2 = 1000;
    public float $peak_3 = 1000;
    public float $peak_4 = 1000;

    public string $census_start = '';
    public string $census_end = '';

    public float $gdd_temp_base = 25;
    public float $gdd_temp_limit = 37;

    protected $listeners = ['setCensusStart', 'setCensusEnd'];
    protected $rules = [

        'peak_1' => 'required',
        'peak_2' => 'required',
        'peak_3' => 'required',
        'peak_4' => 'required',

        'gdd_temp_base' => 'required',
        'gdd_temp_limit' => 'required',
    ];

    public function mount(Pest $pest, Product $product)
    {
        $this->pest = $pest;
        $this->product = $product;

        $row = $this->pest->products()->where('product_id', $product->id)->first();

        $this->peak_1 = $row->pivot->peak_1;
        $this->peak_2 = $row->pivot->peak_2;
        $this->peak_3 = $row->pivot->peak_3;
        $this->peak_4 = $row->pivot->peak_4;

        $this->census_start = $row->pivot->census_start;
        $this->census_end = $row->pivot->census_end;

        $this->gdd_temp_base = $row->pivot->gdd_temp_base;
        $this->gdd_temp_limit = $row->pivot->gdd_temp_limit;
    }

    public function setCensusStart($unix)
    {
        $this->census_start = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function setCensusEnd($unix)
    {
        $this->census_end = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        if ($this->product->id > 0) {
            $this->pest->products()->detach($this->product->id);
            $this->pest->products()->attach($this->product->id, [

                'peak_1' => $this->peak_1,
                'peak_2' => $this->peak_2,
                'peak_3' => $this->peak_3,
                'peak_4' => $this->peak_4,

                'census_start' => $this->census_start,
                'census_end' => $this->census_end,
                'gdd_temp_base' => $this->gdd_temp_base,
                'gdd_temp_limit' => $this->gdd_temp_limit,
            ]);
        }

        $this->redirectRoute('nAdmin.show-pest', $this->pest);
    }

    public function render()
    {

        return view('livewire.admin.forms.edit-pest-product', [

        ])
            ->layout('layouts.tailwind-admin');
    }
}
