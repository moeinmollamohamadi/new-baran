<?php

namespace App\Http\Livewire\Admin;

use App\Models\Device;
use App\Models\Hole;
use Livewire\Component;

class ShowMonitoring extends Component
{
    public string $search = '';
    public string $filter = '';
    public $hid = null;
    protected $queryString = ['search'];

    public function render()
    {
//        $devices = Device::query();

        $devices = Device::query()
            ->orderByDesc('id')
            ->where('Is_Startup', 1)
            ->where(function ($query) {
                $query->where('Serial', 'like', "%$this->search%")
                    ->orWhere('code', 'like', "%$this->search%");
            });


        if ($this->hid)
            $devices->whereIn('id', Hole::query()->where('id', $this->hid)->pluck('Dev_Id'));

        if ($this->filter == 4)
            $devices->where('IsConfiged', 1);
        elseif ($this->filter == 5)
            $devices->where('Is_Startup', 1)->where('IsConfiged', 0);
        elseif ($this->filter == 1)
            $devices->whereIn('id', Hole::query()->where('AcStatus', 0)->pluck('Dev_Id'));


        $holes = Hole::query();

        return view('livewire.admin.show-monitoring', [
            'devices' => $devices->get(),
        ])->with('holes', $holes->cursor())
            ->layout('layouts.tailwind-admin');
    }
}
