<?php

namespace App\Http\Livewire\Admin;

use App\Models\Agent;
use App\Models\Agenthole;
use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;

class ShowWaterManagementAgent extends Component
{
    use WithPagination;

    public $search = '';
    public $price;
    public $agent_id;
    public $agent;
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        if (request('agent_id'))
            $this->agent = Agent::query()->find(request('agent_id'));

    }



    public function togglePumpStatus(Hole $hole)
    {
        $hole->togglePumpStatus();
        $hole->refresh();
    }

    public function change_price(Hole $hole)
    {
        $hole->update(['UnitPrice' => $this->price]);
    }

    public function render()
    {
        $hids = Agenthole::query()->where('agent_id', $this->agent->id)->pluck('hole_id');

        $holes = Hole::query()
            ->whereIn("id", $hids)
            ->orderBy('id', 'desc');

        if ($this->search) {
            $holes->where('Name', 'like', "%$this->search%");
        }

        return view('livewire.admin.show-water-management-agent', [
            'holes' => $holes->paginate(30),
        ])->layout('layouts.tailwind-admin');
    }
}
