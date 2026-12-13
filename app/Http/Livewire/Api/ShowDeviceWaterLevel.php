<?php

namespace App\Http\Livewire\Api;

use App\Jobs\SendConfig;
use App\Models\ApiWaterLevel;
use App\Models\CopmpanyApi;
use App\Models\CopmpanyHoles;
use App\Models\DataDeviceWaterLevel;
use App\Models\DevicesWaterLevel;
use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;

class ShowDeviceWaterLevel extends Component
{
    use WithPagination;

    public $hid = null;

    public $devs_id;
    public $api_id;
    public string $search = '';
    protected $queryString = ['page', 'hid'];
    public function mount()
    {

    }
    public function refresh($id)
    {
        $device=DevicesWaterLevel::query()->find($id);
        if (isset($device)){
            $last_data_device=DataDeviceWaterLevel::query()
                ->where('device_id',$id)
                ->orderBy('id','desc')
                ->first();
            if (isset($last_data_device)&&verta($last_data_device->updated_at)->diffMinutes() >= 5||!isset($last_data_device)) {

                SendConfig::dispatch($device->sim_number, '+ST5', $device->hole_id, 'new', auth()->id());
                $text='دستوربروزرسانی داده به دستگاه سطح آب ';
                $text.=$device->name;
                $text.=' با موفقیت ارسال شد.';
                session()->flash('success', $text);
                $this->emit('refresh',$id);

            }else{
                $text='اطلاعات دستگاه سطح آب ';
                $text.=$device->name;
                $text.=' به تازگی بروزرسانی شده است.برای بروزرسانی مجدد چند دقیقه صبر کنید.';

                session()->flash('error', $text);
            }

        }else{
            session()->flash('error', 'دستگاه سطح آب یافت نشد.');
        }
    }


    public function updatingSearch()
    {
        $this->resetPage();
    }


    public function render()
    {
        $this->api_id=auth()->user()->api->id;

        $copmpanyholes = CopmpanyHoles::query()
            ->where('company_id', $this->api_id)
            ->orderBy('updated_at', 'desc');

        $holes =Hole::query()->whereIn('id',$copmpanyholes->pluck('hole_id')->toArray())->get();


        $this->devs_id=ApiWaterLevel::query()->where('company_id', $this->api_id)
            ->pluck('device_id')->toArray();

        $devices=DevicesWaterLevel::query()->whereIn('id', $this->devs_id);




        if ($this->hid) $devices->where('hole_id', $this->hid);

        if ($this->search) {
            $this->devices->where(function ($query) {

                $query->where('name', 'like', "%$this->search%")
                    ->orWhere('mobile', 'like', "%$this->search%");
            });
        }

        return view('livewire.api.show-device-water-level', [

            'holes' => $holes,
            'devices' => $devices->get(),

        ])
            ->layout('layouts.tailwind-api');
    }
}
