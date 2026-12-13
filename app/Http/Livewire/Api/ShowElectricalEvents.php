<?php
namespace App\Http\Livewire\Api;
use App\Models\DeviceAlert;
use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;

class ShowElectricalEvents extends Component
{
    use WithPagination;

    public string $search = '';
    public $hid;

    protected $queryString = ['page', 'hid', 'search'];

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
            ->whereIn('id', $holes_agent);

        $logs = DeviceAlert::query()
            ->with('hole')
            ->whereIn('hid', $holes_agent);

        if ($this->hid) {
            $logs->where('hid', $this->hid);
        }

        $logs = $logs->orderBy('Date', 'desc');

        return view('livewire.api.show-electrical-events', [
            'logs' => $logs->paginate(500),
            'holes' => $holes->get(),
        ])->layout('layouts.tailwind-api');
    }
}
