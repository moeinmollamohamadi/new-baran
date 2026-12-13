<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Pest;
use App\Models\Product;
use Livewire\Component;

class AddPestProduct extends Component
{
    public Pest $pest;
    public int $product_id = 0;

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

        'product_id' => 'required',

        'peak_1' => 'required',
        'peak_2' => 'required',
        'peak_3' => 'required',
        'peak_4' => 'required',

        'gdd_temp_base' => 'required',
        'gdd_temp_limit' => 'required',
    ];

    public function mount(Pest $pest)
    {
        $this->pest = $pest;

        $excluded = $this->pest->products()->pluck('products.id');

        $this->product_id = Product::query()
            ->whereNotIn('id', $excluded)->value('id');

        $this->census_start = date('Y-m-d', strtotime('last month'));
        $this->census_end = date('Y-m-d', strtotime('now'));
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

        if ($this->product_id > 0) {
            $this->pest->products()->attach($this->product_id, [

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
        $excluded = $this->pest->products()->pluck('products.id');

        $products = Product::query()
            ->whereNotIn('id', $excluded);

        return view('livewire.admin.forms.add-pest-product', [

            'products' => $products->get(),
        ])
            ->layout('layouts.tailwind-admin');
    }
}
