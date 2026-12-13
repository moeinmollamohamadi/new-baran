<?php

namespace App\Http\Livewire\Agricul;

use App\Models\Agrihole;
use App\Models\Piece;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;


class ShowPieces extends Component
{
    use WithPagination;

    public string $search = '';
    public $hid = '';
    public $holes;
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->holes = Agrihole::query()->where('agid', auth()->user()->agricul->id)->get();
        $this->hid = request('hid',);
    }

//    public function delete(Advice $advice)
//    {
//        $advice->delete();
//    }


    public function render()
    {
        $hids = Agrihole::query()->where('agid', auth()->user()->agricul->id)->pluck('hid');


        $pieces = Piece::with(['hole', 'owner', 'product', 'level'])
            ->whereIn("hole_id", $hids)
            ->orderBy('id', 'desc');


        if ($this->hid) $pieces->where('hole_id', $this->hid);

        if ($this->search) {
            $pieces->where('name', 'like', "%$this->search%");
        }

        return view('livewire.agricul.show-pieces', [

            'pieces' => $pieces->paginate(50),
        ]);

    }
}
