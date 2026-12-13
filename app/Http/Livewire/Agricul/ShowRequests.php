<?php

namespace App\Http\Livewire\Agricul;

use App\Models\ListRequest;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowRequests extends Component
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

    public function render()
    {
        $requests = ListRequest::query()
            /*            ->where('reqtypeid', '13')*/
            ->with(['owner', 'hole'])
            ->where("agri_id", auth()->user()->agricul->id)
            ->orderBy('id', 'desc')
            ->orderBy('is_anwsered', 'desc');

//        if ($this->search) {
//            $requests->where('text', 'like', "%$this->search%");
//        }

        return view('livewire.agricul.show-requests', [

            'requests' => $requests->paginate(12),
        ]);

    }
}
