<?php

namespace App\Http\Livewire\Admin;

use App\Models\Hole;
use App\Models\RecivedSmsLog;
use Livewire\Component;
use Livewire\WithPagination;

class ISms extends Component
{
    use WithPagination;

    public string $search = '';
    public $from = null;
    public $hid = null;
    public $hole_select = null;
    protected $queryString = ['page', 'from', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFrom()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function render()
    {
        $sms = RecivedSmsLog::query()
            ->orderByDesc('id')
            ->where(function ($query) {
                $query->where('from', 'like', "%$this->search%")
                    ->orWhere('text', 'like', "%$this->search%");
            });

        if ($this->from) $sms->where('from', $this->from);
        if ($this->hid) {
            $this->hole_select=Hole::query()->find($this->hid);
            $sms->where('from', $this->hole_select->HoleMobile);
        };

        return view('livewire.admin.i-sms', [

            'sms' => $sms->paginate(30),
            'holes' => Hole::query()->get(),
        ]);

    }
}
