<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Product;
use Livewire\Component;

class AddProduct extends Component
{
    public string $name = '';
    public string $type = '';

    public int $pooki = 300;
    public int $rizesh = 400;

    public int $heat_need = 800;
    public int $cool_need = 600;

    public int $water_need = 150;

    public float $gdd_temp_base = 25;
    public float $gdd_temp_limit = 37;

    public string $start_date = '';

    protected $listeners = ['setStartDate'];

    public function mount()
    {
        $this->start_date = today()->toDateString();
    }

    public function setStartDate($unix)
    {
        $this->start_date = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        Product::query()
            ->create([

                'Name' => $this->name,
                'Type' => $this->type,
                'estimated_liter_for_kg' => $this->water_need,
                'coolNeed' => $this->cool_need,
                'heat_need' => $this->heat_need,
                'pooki' => $this->pooki,
                'rizesh' => $this->rizesh,
                'gdd_temp_base' => $this->gdd_temp_base,
                'gdd_temp_limit' => $this->gdd_temp_limit,
                'sale_keshavarzi' => $this->start_date,
            ]);

        $this->redirectRoute('nAdmin.products');
    }

    public function render()
    {
        return view('livewire.admin.forms.add-product', [

        ])
            ->layout('layouts.tailwind-admin');
    }

    protected function getRules(): array
    {
        return [
            'name' => 'required|string',
            'type' => 'required|string',

            'pooki' => 'required|numeric',
            'rizesh' => 'required|numeric',

            'water_need' => 'required|numeric',
            'cool_need' => 'required|numeric',
            'heat_need' => 'required|numeric',

            'gdd_temp_base' => 'required|float',
            'gdd_temp_limit' => 'required|float',
        ];
    }
}
