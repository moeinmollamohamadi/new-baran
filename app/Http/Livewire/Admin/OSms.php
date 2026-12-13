<?php

namespace App\Http\Livewire\Admin;

use App\Models\SmsLog;
use Livewire\Component;
use Livewire\WithPagination;

class OSms extends Component
{
    use WithPagination;

    public string $search = '';
    public $to = null;
    protected $queryString = ['page', 'to', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingTo()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function resend(SmsLog $sms)
    {
        sendSMS($sms->to, $sms->text, false);
    }

    public function render()
    {
        $sms = SmsLog::query()
            ->orderByDesc('id')
            ->where(function ($query) {
                $query->where('to', 'like', "%$this->search%")
                    ->orWhere('text', 'like', "%$this->search%");
            });

        if ($this->to) $sms->where('to', $this->to);

        return view('livewire.admin.o-sms', [

            'sms' => $sms->paginate(30),
        ]);

    }
}
