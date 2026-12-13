<?php

namespace App\Http\Livewire;

use App\Models\Product;
use Livewire\Component;

class SelectProduct extends Component
{
    public $product;
    public $search = '';
    public $modal;

    public function mount($pid, $modal)
    {
        $this->search = '';
        $this->product = Product::query()->find($pid);
        $this->modal = $modal;
    }

    public function getProductTitleProperty()
    {
        return $this->product->full_name ?? '';
    }

    public function resetFilters()
    {
        $this->reset('search');
    }

    public function render()
    {
        $products = Product::query();

        if (!empty($this->search)) {
            $products = $products
                ->selectRaw("*, concat(`Name`, ' ', `Type`) as name")
                ->where('name', 'like', "%$this->search%");
        }

        return view('livewire.select-product', [

            'products' => $products->get()
        ]);
    }

    public function clearSearch()
    {
        $this->search = '';
    }

    public function select($pro)
    {
        $this->product = Product::query()->find($pro);

        $this->emitUp('productSelected', $pro);
    }

}
