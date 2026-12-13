<?php

namespace App\Http\Livewire\Owner;

use App\Models\AlertSoilMoisture;
use Livewire\Component;
use Livewire\WithPagination;

class ShowAlertSarmazadegi extends Component
{
    use WithPagination;
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $logs=AlertSoilMoisture::query()->where('alert_rotobat',true)->orderBy('id','desc');

        return view('livewire.owner.show-alert-sarmazadegi',
            [
                'logs'=>$logs->paginate(50)
            ])
            ->layout('layouts.tailwind-owner');
    }
}
