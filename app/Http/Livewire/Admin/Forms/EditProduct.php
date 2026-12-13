<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Product;
use Livewire\Component;

class EditProduct extends Component
{
    public string $name;
    public string $type;

    public int $pooki = 300;
    public int $rizesh = 400;
    public int $garmazadegi = 2000;

    public int $heat_need = 800;
    public int $cool_need = 600;

    public int $water_need = 150;

    public float $gdd_temp_base = 25;
    public float $gdd_temp_limit = 37;

    public $start_date = '';
    public $product;
    protected $listeners = ['setStartDate'];

    public function mount(Product $product)
    {
        $this->product = $product;

        $this->name = $product->Name;
        $this->type = $product->Type;

        $this->pooki = $product->pooki;
        $this->rizesh = $product->rizesh;
        $this->garmazadegi = $product->garmazadegi;

        $this->gdd_temp_base = $product->gdd_temp_base;
        $this->gdd_temp_limit = $product->gdd_temp_limit;

        $this->heat_need = $product->heat_need;
        $this->cool_need = $product->coolNeed;
        $this->water_need = $product->estimated_liter_for_kg;

        $this->start_date = $product->sale_keshavarzi;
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

        $this->product->update([

            'Name' => $this->name,
            'Type' => $this->type,
            'estimated_liter_for_kg' => $this->water_need,
            'coolNeed' => $this->cool_need,
            'heat_need' => $this->heat_need,
            'pooki' => $this->pooki,
            'rizesh' => $this->rizesh,
            'garmazadegi' => $this->garmazadegi,
            'gdd_temp_base' => $this->gdd_temp_base,
            'gdd_temp_limit' => $this->gdd_temp_limit,
            'sale_keshavarzi' => $this->start_date,
        ]);

        $this->redirectRoute('nAdmin.products');
    }

    public function render()
    {

        return view('livewire.admin.forms.edit-product', [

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
            'garmazadegi' => 'required|numeric',

            'water_need' => 'required|numeric',
            'cool_need' => 'required|numeric',
            'heat_need' => 'required|numeric',

            'gdd_temp_base' => 'required|float',
            'gdd_temp_limit' => 'required|float',
        ];
    }
}
