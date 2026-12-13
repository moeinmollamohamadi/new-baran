<?php

namespace App\Http\Livewire\Admin;

use App\Models\SettingNotification;
use Livewire\Component;
use Livewire\WithPagination;

class ShowNotificationSettings extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function resetSetting(SettingNotification $ns)
    {
        $ns->update([
            'push_at' => $ns->push_at_default,
            'call_at' => $ns->call_at_default,
            'sms_at' => $ns->sms_at_default,
        ]);
    }

    public function render()
    {
        $settings = SettingNotification::query();

        if ($this->search) {
            $settings
                ->where('title', 'like', "%$this->search%")
                ->orWhere('code', 'like', "%$this->search%");
        }

        return view('livewire.admin.show-notification-settings', [

            'settings' => $settings->paginate(50),
        ]);
    }
}
