<?php

namespace App\Http\Livewire\Admin;

use App\Models\Product;
use App\Models\ProductGrowLevel;
use Livewire\Component;

class ShowGrowLevel extends Component
{
    public $level;
    public $product;

    public function mount(Product $product, ProductGrowLevel $level)
    {
        $this->product = $product;
        $this->level = $level;
    }
}
