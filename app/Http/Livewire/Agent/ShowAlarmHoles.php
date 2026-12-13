<?php

namespace App\Http\Livewire\Agent;

use App\Jobs\SendConfig;
use App\Models\Device;
use App\Models\Hole;
use Livewire\Component;
use Livewire\WithPagination;

class ShowAlarmHoles extends Component
{
    use WithPagination;

    public string $search = '';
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

    public function SetState(Device $device, $state)
    {
        $hole = Hole::query()->where('Dev_Id', $device->id)->first();

        if ($hole) {
            if ($this->SendConfig($device['id'], $hole['HoleMobile'], 'pir:' . $state, $hole['id']))
                session()->flash('success', 'دستور پیکربندی  ایستگاه ' . $hole['Name'] . 'با موفقیت ارسال گردید.');
            else
                session()->flash('error', 'ایستگاه' . $hole['Name'] . ' درحال اجرا دستور میباشد. لطفا کمی صبر کنید و دوباره تلاش کنید');
        } else
            session()->flash('error', 'ایستگاه مورد نظر یافت نشد.');
    }

    private function SendConfig($did, $mobile, $command, $hid)
    {
        SendConfig::dispatch($mobile, $command, $hid, 'new', auth()->id());
        return true;
    }


    public function render()
    {
        $holes_agent = auth()->user()->agent->getHoleIds();


        $devices = Device::query()
            ->orderByDesc('id')
            ->whereIn('id', Hole::query()->whereIn('id', $holes_agent)->pluck('Dev_Id'))
            ->where(function ($query) {
                $query->where('Serial', 'like', "%$this->search%")
                    ->orWhere('code', 'like', "%$this->search%");
            });

        $holes = Hole::query()
            ->whereIn('id', auth()->user()->agent->getHoleIds());
        if ($this->hid) $devices->whereIn('id', Hole::query()->where('id', $this->hid)->pluck('Dev_Id'));

        return view('livewire.agent.show-alarm-holes', [

            'devices' => $devices->paginate(12),
            'holes' => $holes->get(),

        ])->layout('layouts.tailwind-agent');

    }

}
