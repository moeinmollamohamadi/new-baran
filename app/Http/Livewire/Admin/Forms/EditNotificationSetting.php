<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\SettingNotification;
use Livewire\Component;
use Livewire\WithPagination;

class EditNotificationSetting extends Component
{
    use WithPagination;

    public $setting;

    public $push = 0;
    public $push_at = '06:00:00';
    public $sms = 0;
    public $sms_at = '06:00:00';
    public $call = 0;
    public $call_at = '06:00:00';


    protected $listeners = [
        'setPushTime',
        'setSMSTime',
        'setCallTime',
    ];

    public function mount($code)
    {
        $this->setting = SettingNotification::query()->where('code', $code)->first();

        $this->push = $this->setting->push_at == 'now' ? -1 : ($this->setting->push_at ? 1 : 0);
        $this->push_at = $this->setting->push_at ?? '06:00:00';
        $this->sms = $this->setting->sms_at == 'now' ? -1 : ($this->setting->push_at ? 1 : 0);
        $this->sms_at = $this->setting->sms_at ?? '06:00:00';
        $this->call = $this->setting->call_at == 'now' ? -1 : ($this->setting->push_at ? 1 : 0);
        $this->call_at = $this->setting->call_at ?? '06:00:00';
    }

    public function getRules()
    {
        return [
            'push' => 'required|integer',
            'push_at' => 'required:date_format:H:i:s',
            'sms' => 'required|integer',
            'sms_at' => 'required:date_format:H:i:s',
            'call' => 'required|integer',
            'call_at' => 'required:date_format:H:i:s',
        ];
    }

    public function setPushTime($unix)
    {
        $this->push_at = date('H:i:s', (int)substr($unix, 0, -3));
    }

    public function setSMSTime($unix)
    {
        $this->sms_at = date('H:i:s', (int)substr($unix, 0, -3));
    }

    public function setCallTime($unix)
    {
        $this->call_at = date('H:i:s', (int)substr($unix, 0, -3));
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {
        $this->validate();

        $this->setting->update([

            'push_at' => $this->push == -1 ? 'now' : ($this->push == 1 ? $this->push_at : null),
            'sms_at' => $this->sms == -1 ? 'now' : ($this->sms == 1 ? $this->sms_at : null),
            'call_at' => $this->call == -1 ? 'now' : ($this->call == 1 ? $this->call_at : null),
        ]);

        $this->emitSelf('saved');
    }

    public function render()
    {
        return view('livewire.admin.forms.edit-notification-setting', [])
            ->layout('layouts.tailwind-admin');
    }
}
