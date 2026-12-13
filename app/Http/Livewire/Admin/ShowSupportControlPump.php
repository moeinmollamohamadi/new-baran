<?php

namespace App\Http\Livewire\Admin;

use App\Models\DevicesControlPump;
use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;

class ShowSupportControlPump extends Component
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
        $devices = DevicesControlPump::query()
            ->orderByDesc('id')
            ->where(function ($query) {
                $query->where('number', 'like', "%$this->search%")
                    ->orWhere('type_id', 'like', "%$this->search%");
            });

        if ($this->hid)
            $devices->where('hole_id', $this->hid);

        $holes = Hole::query()->orderBy('id','desc')->get();

        return view('livewire.admin.show-support-control-pump',[
            'holes'=>$holes,
            'devices'=>$devices->get(),
        ])->layout('layouts.tailwind-admin');
    }
}
