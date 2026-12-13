<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Owner;
use Carbon\Carbon;
use Livewire\Component;

class EditOwnerInformPeriod extends Component
{
    public $owner;

    public $sms = 0;
    public $call = 0;

    public $sms_start_time = '';
    public $sms_end_time = '';

    public $call_start_time = '';
    public $call_end_time = '';

    protected $listeners = ['setSMSEndTime', 'setSMSStartTime', 'setCallEndTime', 'setCallStartTime'];

    public function mount(Owner $owner)
    {
        $this->owner = $owner;

        $this->sms = $owner->Is_Active_Sms ?? 0;
        $this->call = $owner->Is_Active_Call ?? 0;

        if ($owner->Sms_Start_Time || $owner->Sms_End_Time) $this->sms = 2;
        if ($owner->Call_Start_Time || $owner->Call_End_Time) $this->call = 2;

        $this->sms_start_time = Carbon::parse($owner->Sms_Start_Time)->toTimeString();
        $this->sms_end_time = Carbon::parse($owner->Sms_End_Time)->addSecond()->toTimeString();

        $this->call_start_time = Carbon::parse($owner->Call_Start_Time)->toTimeString();
        $this->call_end_time = Carbon::parse($owner->Call_End_Time)->addSecond()->toTimeString();
    }

    public function updated()
    {
        $this->validate();
    }

    public function setSMSStartTime($unix)
    {
        $this->sms_start_time = date('H:i:s', (int)substr($unix, 0, -3));
    }

    public function setSMSEndTime($unix)
    {
        $this->sms_end_time = date('H:i:s', (int)substr($unix, 0, -3));
    }

    public function setCallEndTime($unix)
    {
        $this->call_end_time = date('H:i:s', (int)substr($unix, 0, -3));
    }

    public function setCallStartTime($unix)
    {
        $this->call_start_time = date('H:i:s', (int)substr($unix, 0, -3));
    }

    public function storeOwner()
    {
        $this->validate();

        $this->owner->update([

            'Is_Active_Sms' => $this->sms > 0 ? 1 : 0,
            'Is_Active_Call' => $this->call > 0 ? 1 : 0,

            'Call_Start_Time' => $this->call == 2 ? $this->call_start_time : null,
            'Call_End_Time' => $this->call == 2 ? $this->call_end_time : null,

            'Sms_Start_Time' => $this->sms == 2 ? $this->sms_start_time : null,
            'Sms_End_Time' => $this->sms == 2 ? $this->sms_end_time : null,
        ]);

        $this->emitSelf('saved');
    }

    protected function getRules()
    {
        return [
            'sms_start_time' => ['required', 'date_format:H:i:s', 'before:sms_end_time'],
            'sms_end_time' => ['required', 'date_format:H:i:s', 'after:sms_start_time'],
            'call_start_time' => ['required', 'date_format:H:i:s', 'before:call_end_time'],
            'call_end_time' => ['required', 'date_format:H:i:s', 'after:call_start_time'],
        ];
    }
}
