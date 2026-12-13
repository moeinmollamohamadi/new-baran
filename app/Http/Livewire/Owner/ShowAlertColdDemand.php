<?php

namespace App\Http\Livewire\Owner;

use App\Models\AlertSoilMoisture;
use Livewire\Component;
use Livewire\WithPagination;

class ShowAlertColdDemand extends Component
{
    use WithPagination;
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $logs=AlertSoilMoisture::query()->where('alert_rotobat',false)->orderBy('id','desc');
        return view('livewire.owner.show-alert-cold-demand',
            [
                'logs'=>$logs->paginate(50)
            ])
            ->layout('layouts.tailwind-owner');
    }
}
