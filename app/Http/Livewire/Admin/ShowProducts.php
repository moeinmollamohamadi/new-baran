<?php

namespace App\Http\Livewire\Admin;

use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class ShowProducts extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

//    public function delete(Product $advice)
//    {
//        $advice->delete();
//    }

    public function render()
    {
        $products = Product::query()
            ->orderBy('id', 'desc');

        if ($this->search) {
            $products->where(function ($query) {
                $query->where('Name', 'like', "%$this->search%")
                    ->orWhere('Type', 'like', "%$this->search%");
            });
        }

        return view('livewire.admin.show-products', [

            'products' => $products->paginate(30),
        ]);

    }
}
