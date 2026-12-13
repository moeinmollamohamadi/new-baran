<?php

namespace App\Http\Livewire\Admin;

use App\Models\Agent;
use App\Models\Agenthole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ShowAgents extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function toggleActivation(Agent $agriculture)
    {
        $agriculture->toggleActivation();
    }

    public function delete(Agent $agent)
    {
        DB::beginTransaction();
        Agenthole::query()->where('agent_id', $agent->id)->delete();
        $agent->delete();
        DB::commit();
    }

    public function render()
    {
        return view('livewire.admin.show-agents', [

            'agents' => $this->agentsQuery()->paginate(30),
        ])
            ->layout('layouts.tailwind-admin');

    }

    /**
     * @return Builder
     */
    public function agentsQuery(): Builder
    {
        $agents = Agent::query()->orderBy('id','desc');

        if ($this->search) {
            $agents
                ->where('Name_Lname', 'like', "%$this->search%")
                ->orWhere('Mobile', 'like', "%$this->search%");
        }
        return $agents;
    }
}
