<?php

namespace App\Http\Livewire\Admin;

use App\Models\ApiWaterLevel;
use App\Models\CopmpanyApi;
use App\Models\DevicesWaterLevel;
use App\Models\Owner;
use App\Models\OwnerWaterLevel;
use Livewire\Component;
use Livewire\WithPagination;

class ShowApisDeviceWaterLevel extends Component
{
    use WithPagination;

    public $hid = null;
    public $device;
    public $dev_id;
    public $apis_id;
    public string $search = '';
    protected $queryString = ['page', 'hid'];
    public function mount()
    {


        $this->dev_id=request('water_level_id');
        $this->device=DevicesWaterLevel::query()->find($this->dev_id);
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
        ApiWaterLevel::query()
            ->where('device_id',$this->dev_id)
            ->where('company_id',$id)
            ->delete();
    }

    public function render()
    {

        $this->device=DevicesWaterLevel::query()->find($this->dev_id);
        $this->apis_id=ApiWaterLevel::query()->where('device_id',$this->dev_id)
            ->pluck('company_id')->toArray();

        $apis = CopmpanyApi::query()
            ->whereIn('id',$this->apis_id)
            ->orderBy('id', 'desc');


        if ($this->hid) $apis->where('hid', $this->hid);

        if ($this->search) {
            $apis->where(function ($query) {

                $query->where('name', 'like', "%$this->search%")
                    ->orWhere('contact_name', 'like', "%$this->search%")
                    ->orWhere('mobile', 'like', "%$this->search%");
            });
        }
        return view('livewire.admin.show-apis-device-water-level', [

            'apis' => $apis->paginate(30),
            'devices' => DevicesWaterLevel::query()->get(),
        ])
            ->layout('layouts.tailwind-admin');
    }
}
