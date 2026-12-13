<?php

namespace App\Http\Livewire\Agent;

use App\Models\ListRequest;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowRequests extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page'];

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
            ->with(['owner', 'hole'])
            /*->where("agri_id", LoginManager::get_agent_id())*/
            ->whereIn('hid', auth()->user()->agent->getHoleIds())
            ->orderBy('id', 'desc')
            ->orderBy('is_anwsered', 'desc');

//        if ($this->search) {
//            $requests->where('text', 'like', "%$this->search%");
//        }

        return view('livewire.agent.show-requests', [

            'requests' => $requests->paginate(12),
        ]);

    }
}
