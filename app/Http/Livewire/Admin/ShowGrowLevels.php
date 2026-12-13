<?php

namespace App\Http\Livewire\Admin;

use App\Models\Product;
use App\Models\ProductGrowLevel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ShowGrowLevels extends Component
{
    use WithPagination;

    public string $search = '';
    public $product;
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount(Product $product)
    {
        $this->product = $product;
    }

    public function delete(ProductGrowLevel $level)
    {
        $level->delete();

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

    public function handleSortOrderChange($sortOrder)
    {

        DB::beginTransaction();

        $sum = 0;

        foreach ($sortOrder as $id) {

            $level = ProductGrowLevel::query()->find($id);

            $sum += $level->gdd;

            $level->sum_gdd = $sum;
            $level->save();
        }

        DB::commit();
    }

    public function render()
    {
        $growLevels = ProductGrowLevel::query()
            ->where('product_id', $this->product->id)
            ->orderBy('sum_gdd');


        if ($this->search) {
            $growLevels->where(function ($query) {
                $query->where('title', 'like', "%$this->search%");
            });
        }

        return view('livewire.admin.show-grow-levels', [

            'growLevels' => $growLevels->get(),
        ]);

    }
}
