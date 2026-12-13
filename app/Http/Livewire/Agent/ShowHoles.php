<?php

namespace App\Http\Livewire\Agent;

use App\Models\Agenthole;
use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowHoles extends Component
{
    use WithPagination;

    public $search = '';
    public $price;
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }


    public function darkApiForecast(Hole $hole)
    {
        return $hole->forecast(false);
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
        $hids = Agenthole::query()->where('agent_id', auth()->user()->agent->id)->pluck('hole_id');

        $holes = Hole::query()
            ->whereIn("id", $hids)
            ->orderBy('id', 'desc');

        if ($this->search) {
            $holes->where('Name', 'like', "%$this->search%");
        }


        return view('livewire.agent.show-holes', [

            'holes' => $holes->paginate(12),
        ]);

    }
}
