<?php

namespace App\Http\Livewire\Owner;

use App\Models\Owner;
use App\Models\SmsLog;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Livewire\WithPagination;

class ShowLogesms extends Component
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
        $smss = SmsLog::query()
            ->where('to', Owner::query()->find(SessionManager::getOwnerId())['Mobile1'])
            ->where('Created_at', '>=', now()->subMonth(3))
            ->orderBy('Created_at', 'desc');

        return view('livewire.owner.show-logesms', [

            'smss' => $smss->paginate(12),
        ]);
    }
}
