<?php

namespace App\Http\Livewire\Admin;

use App\Models\DeviceTracker;
use Livewire\Component;

class ShowSupportGps extends Component
{
    public string $search = '';
    public function render()
    {
        $devices = DeviceTracker::query()
            ->orderByDesc('id')
            ->where(function ($query) {
                $query->where('name', 'like', "%$this->search%");
                $query->orWhere('mobile', 'like', "%$this->search%");
            });


        return view('livewire.admin.show-support-gps', [

            'devices' => $devices->get(),
        ])->layout('layouts.tailwind-admin');
    }
}
