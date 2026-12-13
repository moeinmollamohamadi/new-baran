<?php

namespace App\Http\Livewire\Agricul;

use App\Models\Advice;
use Livewire\Component;
use Livewire\WithPagination;

class ShowAdvices extends Component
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

    public function delete(Advice $advice)
    {
        $advice->delete();
    }

    public function render()
    {

        $holes_id=auth()->user()->agricul->getHoleIds();

        $advices = Advice::query()
            ->where('is_accept', 1)
            ->whereIn('hole_id',$holes_id)
            ->orWhere("agri_id", \auth()->user()->agricul->id)
            /*            ->whereDate('expire', '>=', today())*/
            ->whereDate('expire', '>=', date('Y-m-d'))
            ->whereDate('start', '<=', today())
            ->orderBy('id', 'desc');

        if ($this->search) {
            $advices->where('text', 'like', "%$this->search%");
        }

        return view('livewire.agricul.show-advices', [

            'advices' => $advices->paginate(20),
        ]);

    }
}
