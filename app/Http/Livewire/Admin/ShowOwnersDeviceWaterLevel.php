<?php

namespace App\Http\Livewire\Admin;

use App\Models\AgriEstimate;
use App\Models\DevicesWaterLevel;
use App\Models\DropAcceptOwner;
use App\Models\ListRequest;
use App\Models\Owner;
use App\Models\OwnerNafaghe;
use App\Models\OwnerWaterLevel;
use App\Models\Piece;
use App\Models\SellWater;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ShowOwnersDeviceWaterLevel extends Component
{
    use WithPagination;

    public $hid = null;
    public $device;
    public $dev_id;
    public $owners_id;
    public string $search = '';
    protected $queryString = ['page', 'hid'];
    public function mount()
    {


        $this->dev_id=request('water_level_id');
        $this->device=DevicesWaterLevel::query()->find(request('water_level_id'));
        if (!$this->device){
            $this->redirectRoute('nAdmin.devices-water-level');
        }


    }

    public function updatingSearch()
    {
        $this->resetPage();
    }


    public function delete($id)
    {
        OwnerWaterLevel::query()
            ->where('device_id',$this->dev_id)
            ->where('owner_id',$id)
            ->delete();
    }

    public function render()
    {

        $this->owners_id=OwnerWaterLevel::query()->where('device_id',$this->dev_id)
            ->pluck('owner_id')->toArray();

        $owners = Owner::query()
            ->whereIn('id',$this->owners_id)
            ->orderBy('id', 'desc')
            ->with('hole');

        if ($this->hid) $owners->where('hid', $this->hid);

        if ($this->search) {
            $owners->where(function ($query) {

                $query->where('Name', 'like', "%$this->search%")
                    ->orWhere('Lname', 'like', "%$this->search%")
                    ->orWhere('Mobile1', 'like', "%$this->search%")
                    ->orWhere('Mobile2', 'like', "%$this->search%");
            });
        }
        return view('livewire.admin.show-owners-device-water-level', [

            'owners' => $owners->paginate(30),
            'devices' => DevicesWaterLevel::query()->get(),
        ])
            ->layout('layouts.tailwind-admin');
    }
}
