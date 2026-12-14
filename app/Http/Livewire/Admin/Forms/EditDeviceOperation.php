<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Jobs\SendConfig;
use App\Models\Device;
use App\Models\DeviceConfigHistory;
use Livewire\Component;

class EditDeviceOperation extends Component
{
    public $device;
    public $hole;
    public $cfg_pir = 0;
    public $cfg_hole = '';


    public function mount(Device $device)
    {
        $this->device = $device;
        $this->hole = $device->hole;
    }

    public function refresh()
    {
        $this->sendCommandNoCheck('st1?*sf');

        $this->emitSelf('refresh_sent');
    }

    public function lastRefresh()
    {
        $last = DeviceConfigHistory::query()->where('device_id', $this->device->id)->where('config', 'st1?*sf')->value('created_at');

        if (!$last) return 'هرگز';

        return verta($last)->formatJalaliDatetime();
    }

    public function reset_factory()
    {
        $this->sendCommandNoCheck('rtfs');

        $this->emitSelf('reset_factory_sent');
    }

    public function lastResetFactory()
    {
        $last = DeviceConfigHistory::query()->where('device_id', $this->device->id)->where('config', 'rtfs')->value('created_at');

        if (!$last) return 'هرگز';

        return verta($last)->formatJalaliDatetime();
    }

    public function reset_normal()
    {
        $this->sendCommandNoCheck('rst!*sf');

        $this->emitSelf('reset_normal_sent');
    }

    public function lastResetNormal()
    {
        $last = DeviceConfigHistory::query()->where('device_id', $this->device->id)->where('config', 'rst!')->value('created_at');

        if (!$last) return 'هرگز';

        return verta($last)->formatJalaliDatetime();
    }
    public function render()
    {
        return view('livewire.admin.forms.edit-device-operation')->layout('layouts.tailwind-admin');
    }

    private function sendCommandNoCheck($command)
    {
        SendConfig::dispatch($this->hole->HoleMobile, $command, $this->hole->id, 'new', auth()->id());
    }


}
