<?php

namespace App\Http\Livewire\Owner;

use App\Models\DeviceAlert;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Livewire\WithPagination;

class ShowElectricalEvents extends Component
{
    use WithPagination;

    public function render()
    {
        $logs = DeviceAlert::query()
            ->orderBy('Date', 'desc')
            ->where('hid', SessionManager::getHoleId())
            ->whereIn('Alart_Type', ['ACOFF', 'ACON'])
            ->paginate(12);
        return view('livewire.owner.show-electrical-events', ['logs' => $logs]);
    }
}
