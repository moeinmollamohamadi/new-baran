<?php

namespace App\Http\Livewire\Admin;

use App\Models\CallLog;
use Livewire\Component;
use Livewire\WithPagination;

class OCalls extends Component
{
    use WithPagination;

    public string $search = '';
    public $to = null;
    protected $queryString = ['page', 'to', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function resend(CallLog $call)
    {
        sendCall($call->txt, $call->Mobile);
    }

    public function render()
    {
        $calls = CallLog::query()
            ->orderBy('id', 'desc')
            ->where(function ($query) {
                $query->where('Mobile', 'like', "%$this->search%")
                    ->orWhere('txt', 'like', "%$this->search%");
            });

        if ($this->to) $calls->where('Mobile', $this->to);

        return view('livewire.admin.o-calls', [

            'calls' => $calls->paginate(30),
        ]);

    }
}
