<?php

namespace App\Http\Livewire\Admin;

use App\Models\Pest;
use Livewire\Component;

class ShowPestProducts extends Component
{
    public Pest $pest;

    public function delete($product_id)
    {
        $this->pest->products()->detach($product_id);
        $this->pest->refresh();
    }

    public function render()
    {
        $products = $this->pest->products();

        return view('livewire.admin.show-pest-products', [

            'products' => $products->paginate(),
        ]);
    }
}
