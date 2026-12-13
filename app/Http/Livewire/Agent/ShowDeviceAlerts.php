<?php

namespace App\Http\Livewire\Agent;

use App\Models\Hole;
use App\Models\PIRAlert;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowDeviceAlerts extends Component
{
    use WithPagination;

    public $hid;
    protected $queryString = ['page', 'hid'];

    public function mount()
    {

    }


    public function render()
    {
        $pir_alerts = PIRAlert::query()
            ->whereIn('hid', auth()->user()->agent->getHoleIds())
            ->where('datetime', '>', now()->subMonth())
            ->orderBy('id', 'desc');

        $holes = Hole::query()
            ->whereIn('id', auth()->user()->agent->getHoleIds());

        if ($this->hid != 0) $pir_alerts->where('hid', $this->hid);

        /*        if ($this->search) {
                    $pir_alerts->where(function ($query){
                        $query->where('datetime', 'like', "%$this->search%");
                    });
                }*/

        return view('livewire.agent.show-device-alerts', [
            'pir_alerts' => $pir_alerts->paginate(12),
            'holes' => $holes->get(),
        ]);
    }
}
