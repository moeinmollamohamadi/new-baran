<?php

namespace App\Http\Livewire\Owner;

use App\Models\CallLog;
use App\Models\Owner;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Livewire\WithPagination;

class ShowLogecall extends Component
{
    use WithPagination;

    public string $search = '';
    public $hid;
    protected $queryString = ['page', 'hid', 'search'];

    public function updatingHid()
    {
        $this->resetPage();
    }


    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $calls = CallLog::query()
            ->where('Mobile', Owner::query()->find(SessionManager::getOwnerId())['Mobile1'])
            ->where('Created_at', '>=', now()->subMonth(3))
            ->orderBy('Created_at', 'desc');

        return view('livewire.owner.show-logecall', [
            'calls' => $calls->paginate(12),
        ]);
    }
}
