<?php

namespace App\Http\Livewire\Agent;

use App\Models\DeviceAlert;
use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowElectricalEvents extends Component
{
    use WithPagination;

    public string $search = '';
    public $hid;
    protected $queryString = ['page', 'hid'];

    public function updatingHid()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {


        $this->hid = request('hid', 0);

    }

    public function render()
    {
        $holes_agent = auth()->user()->agent->getHoleIds();

        $holes = Hole::query()
            ->whereIn('id', auth()->user()->agent->getHoleIds());

        $logs = DeviceAlert::query()
            ->orderBy('Date', 'desc')
            ->whereIn('Alart_Type', ['ACOFF', 'ACON'])
            ->whereIn('hid', $holes_agent);

        if ($this->hid) $logs->where('hid', $this->hid);
        $logs->update(['isSeen' => 1,]);

        return view('livewire.agent.show-electrical-events', [
            'logs' => $logs->paginate(12),
            'holes' => $holes->get(),
        ]);

    }
}
