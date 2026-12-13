<?php

namespace App\Http\Livewire\Admin;

use App\Models\DataDeviceWaterLevel;
use App\Models\DevicesWaterLevel;
use App\Models\Hole;


use Livewire\Component;
use Livewire\WithPagination;

class ShowSupportWaterLevels extends Component

{
    use WithPagination;

    public string $search = '';
    public string $filter = '';
    public $hid = null;
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->hid = request('hid');
    }


    public function render()
    {

        $devices = DevicesWaterLevel::query()
            ->orderByDesc('id')
            ->where(function ($query) {
                $query->where('name', 'like', "%$this->search%")
                    ->orWhere('type', 'like', "%$this->search%");
            });


        if ($this->hid)
            $devices->where('hole_id', $this->hid);



        $holes = Hole::query()->orderBy('id','desc');

        return view('livewire.admin.show-support-water-levels', [

            'devices' => $devices->get(),
        ])->with('holes', $holes->cursor())->layout('layouts.tailwind-admin');

    }

}
