<?php

namespace App\Http\Livewire\Admin;

use App\Models\DeviceAlert;
use Livewire\Component;
use Livewire\WithPagination;

class ShowAlerts extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function set_seen(DeviceAlert $alert)
    {
        $alert->update(['isSeen' => 1]);
    }

    public function render()
    {
        $alerts = DeviceAlert::query()
            ->with('device')
            ->orderByDesc('id');
//            ->where(function ($query){
//                $query->where('Serial', 'like', "%$this->search%")
//                    ->orWhere('code', 'like', "%$this->search%");
//            });

        return view('livewire.admin.show-alerts', [

            'alerts' => $alerts->paginate(30),
        ])
            ->layout('layouts.tailwind-admin');

    }
}
