<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Jobs\SendConfig;
use App\Models\Device;
use App\Models\DeviceConfigHistory;
use App\Models\RecivedSmsLog;
use App\Models\SmsLog;
use Illuminate\Support\Carbon;
use Livewire\Component;

class EditDeviceConfig extends Component
{
    public $device;
    public $hole;
    public $cfg_pir = 0;
    public $cfg_time = 'تاریخ و ساعت جاری';
    public $cfg_xy = '';
    public $cfg_giah = '';
    public $cfg_hole = '';
    public $cfg_sahrayi = 0;
    public $cfg_min_sim_charge = 0;
    public $cfg_max_temp = 0;
    public $cfg_max_wind = 0;

    public $cfg_pir_start = 23;
    public $cfg_pir_end = 7;


    public function mount(Device $device)
    {
        $this->device = $device;
        $this->hole = $device->hole;

        $this->cfg_giah = $device->Giah;
        $this->cfg_pir = $device->PIR_Status ? 1 : 0;
        $this->cfg_max_temp = $device->High_Temp;
        $this->cfg_max_wind = $device->Max_Wind_Speed;
        $this->cfg_pir_start = $device->PIR_On_TIME ?? $this->cfg_pir_start;
        $this->cfg_pir_end = $device->PIR_OFF_TIME ?? $this->cfg_pir_end;
        $this->cfg_min_sim_charge = 25;
        $this->cfg_sahrayi = $this->hole ? $this->hole->Number_Sahrayi : 'ثبت نشده';
        $this->cfg_hole = $this->hole ? $this->hole->Name : 'ثبت نشده';
        $this->cfg_xy = $device->utmx . '-' . $device->utmy;
    }

    public function refresh()
    {
        $this->sendCommand('st1?-sf');

        $this->emitSelf('refresh_sent');
    }

    private function sendCommand($command)
    {
        SendConfig::dispatch($this->hole->HoleMobile, $command, $this->hole->id, 'new', auth()->id());
    }

    public function reset_factory()
    {
        $this->sendCommand('rtfs');

        $this->emitSelf('reset_factory_sent');
    }

    public function setPIRTime()
    {
        $this->sendCommand('scr:' . $this->cfg_pir_start . '_' . $this->cfg_pir_end);

        $this->emitSelf('pir_time_sent');
    }

    public function getPIRTimeConfigStatus()
    {
        $last = DeviceConfigHistory::query()
            ->where('device_id', $this->device->id)
            ->orderByDesc('id')
            ->PIRTimeConfig()
            ->first();

        if (!$last) return "قبلا تنظیم نشده است!";

        $parts = $last->getConfigParts();

        $time = verta($parts['datetime'])->formatJalaliDatetime();
        $val = $parts['raw_val'];

        return "آخرین تنظیم ارسال شده مقدار $val در $time";
    }

    public function setSimChargeMin()
    {
        $this->sendCommand('cra:' . $this->cfg_min_sim_charge);

        $this->emitSelf('min_sim_charge_sent');
    }

    public function getSimChargeMinConfigStatus()
    {
        $last = DeviceConfigHistory::query()
            ->where('device_id', $this->device->id)
            ->orderByDesc('id')
            ->SimChargeMinConfig()
            ->first();

        if (!$last) return "قبلا تنظیم نشده است!";

        $parts = $last->getConfigParts();

        $time = verta($parts['datetime'])->formatJalaliDatetime();
        $val = $parts['val'];

        return "آخرین تنظیم ارسال شده مقدار $val در $time";
    }

    public function setMaxTemp()
    {
        $this->sendCommand('sht:' . $this->cfg_max_temp);

        $this->emitSelf('max_temp_sent');
    }

    public function getMaxTempConfigStatus()
    {
        $last = DeviceConfigHistory::query()
            ->where('device_id', $this->device->id)
            ->orderByDesc('id')
            ->TempMaxConfig()
            ->first();

        if (!$last) return "قبلا تنظیم نشده است!";

        $parts = $last->getConfigParts();

        $time = verta($parts['datetime'])->formatJalaliDatetime();
        $val = $parts['val'];

        return "آخرین تنظیم ارسال شده مقدار $val در $time";
    }

    public function setMaxWind()
    {
        $this->sendCommand('wsa:' . $this->cfg_max_temp);

        $this->emitSelf('max_wind_sent');
    }

    public function getMaxWindConfigStatus()
    {
        $last = DeviceConfigHistory::query()
            ->where('device_id', $this->device->id)
            ->orderByDesc('id')
            ->WindMaxConfig()
            ->first();

        if (!$last) return "قبلا تنظیم نشده است!";

        $parts = $last->getConfigParts();

        $time = verta($parts['datetime'])->formatJalaliDatetime();
        $val = $parts['val'];

        return "آخرین تنظیم ارسال شده مقدار $val در $time";
    }

    public function setGiah()
    {
        $this->sendCommand('nng:' . $this->cfg_giah);

        $this->emitSelf('giah_sent');
    }

    public function getGiahConfigStatus()
    {
        $last = DeviceConfigHistory::query()
            ->where('device_id', $this->device->id)
            ->orderByDesc('id')
            ->GiahNameConfig()
            ->first();

        if (!$last) return "قبلا تنظیم نشده است!";

        $parts = $last->getConfigParts();

        $time = verta($parts['datetime'])->formatJalaliDatetime();
        $val = $parts['val'];

        return "آخرین تنظیم ارسال شده مقدار $val در $time";
    }

    public function setHole()
    {
        $this->sendCommand('nch:' . $this->cfg_hole);

        $this->emitSelf('hole_sent');
    }

    public function getHoleConfigStatus()
    {
        $last = DeviceConfigHistory::query()
            ->where('device_id', $this->device->id)
            ->orderByDesc('id')
            ->HoleNameConfig()
            ->first();

        if (!$last) return "قبلا تنظیم نشده است!";

        $parts = $last->getConfigParts();

        $time = verta($parts['datetime'])->formatJalaliDatetime();
        $val = $parts['val'];

        return "آخرین تنظیم ارسال شده مقدار $val در $time";
    }

    public function setTime()
    {
        $this->sendCommand('T&d:' . date('H:i:s-y/m/d'));

        $this->emitSelf('time_sent');
    }

    public function getTimeConfigStatus()
    {
        $last = DeviceConfigHistory::query()
            ->where('device_id', $this->device->id)
            ->orderByDesc('id')
            ->TimeConfig()
            ->first();

        if (!$last) return "قبلا تنظیم نشده است!";

        $parts = $last->getConfigParts();

        $time = verta($parts['datetime'])->formatJalaliDatetime();
        $val = verta($parts['val'])->formatJalaliDatetime();

        return "آخرین تنظیم ارسال شده مقدار $val در $time";
    }

    public function setSahrayi()
    {
        $this->sendCommand('nds:' . $this->hole->Number_Sahrayi);

        $this->emitSelf('sahrayi_sent');
    }

    public function getSahrayiConfigStatus()
    {
        $last = DeviceConfigHistory::query()
            ->where('device_id', $this->device->id)
            ->orderByDesc('id')
            ->SahrayiConfig()
            ->first();

        if (!$last) return "قبلا تنظیم نشده است!";

        $parts = $last->getConfigParts();

        $time = verta($parts['datetime'])->formatJalaliDatetime();
        $val = $parts['val'];

        return "آخرین تنظیم ارسال شده مقدار $val در $time";
    }

    public function setXY()
    {
        $this->sendCommand('x-y:' . $this->device->utmx . '-' . $this->device->utmy);

        $this->emitSelf('xy_sent');
    }

    public function getXYConfigStatus()
    {
        $last = DeviceConfigHistory::query()
            ->where('device_id', $this->device->id)
            ->orderByDesc('id')
            ->XYConfig()
            ->first();

        if (!$last) return "قبلا تنظیم نشده است!";

        $parts = $last->getConfigParts();

        $time = verta($parts['datetime'])->formatJalaliDatetime();
        $val = $parts['raw_val'];

        return "آخرین تنظیم ارسال شده مقدار $val در $time";
    }

    public function setPIR()
    {
        $this->sendCommand('pir:' . ($this->cfg_pir == "1" ? '1' : '0'));

        $this->emitSelf('pir_sent');
    }

    public function getPIRConfigStatus()
    {
        $last = DeviceConfigHistory::query()
            ->where('device_id', $this->device->id)
            ->orderByDesc('id')
            ->PIRConfig()
            ->first();

        if (!$last) return "قبلا تنظیم نشده است!";

        $parts = $last->getConfigParts();

        $time = verta($parts['datetime'])->formatJalaliDatetime();
        $val = $parts['val'] ? 'فعال' : 'غیرفعال';

        return "آخرین تنظیم ارسال شده مقدار $val در $time";
    }

    public function isSet($pat1, $pat2): bool
    {
        $last_time = SmsLog::query()->where([
            ['to', $this->hole->HoleMobile],
            ['text', 'like', $pat1 . '%']
        ])
            ->orderBy('Date', 'desc')
            ->orderBy('Time', 'desc')
            ->first();

        $last_reset_factory = SmsLog::query()->where([
            ['to', $this->hole->HoleMobile],
            ['text', 'like', 'rtfs']
        ])
            ->orderBy('Date', 'desc')
            ->orderBy('Time', 'desc')
            ->first();

        if (Carbon::parse($last_time['Date'] . ' ' . $last_time['Time']) <= Carbon::parse($last_reset_factory['Date'] . ' ' . $last_reset_factory['Time'])) return false;

        if ($last_time) {

            $received = RecivedSmsLog::query()->where([
                ['from', $this->hole->HoleMobile],
                ['text', 'like', $pat2 . '%'],
                ['Time', '>', $last_time->Time ? $last_time->Time : date('H:i:s')],
                ['Date', $last_time->Date ? $last_time->Date : date('Y-m-d')]
            ])
                ->orderBy('Date', 'desc')
                ->orderBy('Time', 'desc')
                ->first();

            if ($received) {

                return true;
            }
        }

        return false;
    }
    public function render()
    {
        return view('livewire.admin.forms.edit-device-config')->layout('layouts.tailwind-admin');
    }

}
