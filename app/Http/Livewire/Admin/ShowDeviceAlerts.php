<?php

namespace App\Http\Livewire\Admin;

use App\Models\Device;
use App\Models\DeviceAlert;
use Livewire\Component;
use Livewire\WithPagination;

class ShowDeviceAlerts extends Component
{
    use WithPagination;

    public string $search = '';
    public $device;
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount(Device $device)
    {
        $this->device = $device;
    }

    public function set_seen(DeviceAlert $alert)
    {
        $alert->update(['isSeen' => 1]);
    }

    public function render()
    {
        $alerts = DeviceAlert::query()
            ->where('Dev_id', $this->device->id)
            ->orderByDesc('id');
//            ->where(function ($query){
//                $query->where('Serial', 'like', "%$this->search%")
//                    ->orWhere('code', 'like', "%$this->search%");
//            });


        return view('livewire.admin.show-device-alerts', [

            'alerts' => $alerts->paginate(30),
        ]);

    }
}
