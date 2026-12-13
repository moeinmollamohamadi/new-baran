<?php

namespace App\Http\Livewire\Admin;

use App\Models\ListRequest;
use App\Models\Owner;
use Livewire\Component;
use Livewire\WithPagination;

class ShowRequests extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];
    public $owner_id;
    public $agent_id;
    public $owner;
    public $agent;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        if (request('owner_id'))
            $this->owner_id = request('owner_id');
        if (request('agent_id'))
            $this->agent_id = request('agent_id');

    }

//    public function delete(Advice $advice)
//    {
//        $advice->delete();
//    }

    public function render()
    {
        $requests = ListRequest::query()
            ->with(['owner', 'hole'])
            ->orderBy('id', 'desc')
            ->orderBy('is_anwsered', 'desc');


        if ($this->owner_id) {
            $this->owner = Owner::query()
                ->where('id', $this->owner_id)->first();

            $requests->where('owid', "$this->owner_id");
        }
//        if ($this->agent_id) {
//            $this->agent=Agent::query()
//                ->where('id',$this->agent_id)->first();
//
//            $requests->where('agent_id',  "$this->agent_id");
//        }

        if ($this->search) {
            $requests->where('text', 'like', "%$this->search%");
        }

        return view('livewire.admin.show-requests', [

            'requests' => $requests->paginate(30),
        ]);

    }
}
