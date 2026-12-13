<?php

namespace App\Http\Livewire\Agent\Forms;

use App\Jobs\SendConfig;
use App\Models\Device;
use App\Models\Hole;
use Livewire\Component;

class EditDeviceConfig extends Component
{
    public $device;
    public $erorr;
    public $hole;
    public $src;
    public $PIR_OFF_TIME;
    public $PIR_On_TIME;


    protected $listeners = ['start_config', 'end_config'];

    public function mount(Device $device)
    {
        $this->device = $device;
        $this->PIR_On_TIME = $device->PIR_On_TIME;
        $this->PIR_OFF_TIME = $device->PIR_OFF_TIME;
        $this->hole = Hole::query()->where('Dev_Id', $device->id)->first();

    }

    public function updated()
    {
        $this->validate();
    }

    public function start_config($unix)
    {
        $this->PIR_On_TIME = date('H', (int)substr($unix, 0, -3));
    }

    public function end_config($unix)
    {
        $this->PIR_OFF_TIME = date('H', (int)substr($unix, 0, -3));
    }

    public function storeTime()
    {
        $this->validate();
        $Time_Pir = $this->PIR_On_TIME . '_' . $this->PIR_OFF_TIME;
        if ($this->hole) {
            if ($this->SendConfig($this->device['id'], $this->hole['HoleMobile'], 'scr:' . $Time_Pir, $this->hole['id']))
                session()->flash('success', 'دستور پیکربندی با موفقیت ارسال گردید.');
            else
                session()->flash('error', 'ایستگاه درحال اجرا دستور میباشد. لطفا کمی صبر کنید و دوباره تلاش کنید');
        } else
            session()->flash('error', 'ایستگاه مورد نظر یافت نشد.');

    }

    private function SendConfig($did, $mobile, $command, $hid)
    {
        SendConfig::dispatch($mobile, $command, $hid, 'new', auth()->id());
        return true;
    }

    public function SetState($state)
    {
        if ($this->hole) {
            if ($this->SendConfig($this->device['id'], $this->hole['HoleMobile'], 'pir:' . $state, $this->hole['id']))
                session()->flash('success', 'دستور پیکربندی با موفقیت ارسال گردید.');
            else
                session()->flash('error', 'ایستگاه درحال اجرا دستور میباشد. لطفا کمی صبر کنید و دوباره تلاش کنید');
        } else
            session()->flash('error', 'ایستگاه مورد نظر یافت نشد.');
    }

    public function render()
    {
        return view('livewire.agent.forms.edit-device-config', [

        ])->layout('layouts.tailwind-agent');
    }

    protected function getRules()
    {
        return [
            'PIR_OFF_TIME' => ['required', 'date_format:H'],
            'PIR_On_TIME' => ['required', 'date_format:H'],
        ];
    }
}
