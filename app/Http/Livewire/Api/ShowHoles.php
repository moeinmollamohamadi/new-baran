<?php

namespace App\Http\Livewire\Api;

use App\Models\CopmpanyHoles;
use Livewire\Component;
use Livewire\WithPagination;

class ShowHoles extends Component
{
    use WithPagination;

    public $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function accept(CopmpanyHoles $hole)
    {
        $hole->accept();
    }

    public function render()
    {
        $holes = CopmpanyHoles::query()
            ->where('company_id', auth()->user()->api->id)
            ->orderBy('updated_at', 'desc');
//            ->with(['hole']);

//        if ($this->search) {
//            $owners = $owners
//                ->where('Name', 'like', "%$this->search%")
//                ->orWhere('Lname', 'like', "%$this->search%")
//                ->orWhere('Mobile1', 'like', "%$this->search%")
//                ->orWhere('Mobile2', 'like', "%$this->search%");
//        }

        return view('livewire.api.show-holes')
            ->with('holes', $holes->get());
    }
}
