<?php

namespace App\Http\Livewire\Agricul;

use App\Models\Agrihole;
use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowHoles extends Component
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

//    public function delete(Advice $advice)
//    {
//        $advice->delete();
//    }

    public function darkApiForecast(Hole $hole)
    {
        return $hole->forecast(false);
    }

    public function render()
    {
        $hids = Agrihole::query()->where('agid', auth()->user()->agricul->id)->pluck('hid');

        $holes = Hole::query()
            ->whereIn("id", $hids)
            ->orderBy('id', 'desc');

        if ($this->search) {
            $holes->where('Name', 'like', "%$this->search%");
        }

        return view('livewire.agricul.show-holes', [

            'holes' => $holes->paginate(12),
        ]);
    }
}
