<?php

namespace App\Http\Livewire\Owner;

use App\Models\HoleStatus;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Livewire\WithPagination;

class ShowPumpEvents extends Component
{
    use WithPagination;

    public function render()
    {
        $reports = HoleStatus::query()
            ->where("hid", SessionManager::getHoleId())
            ->orderBy('id', 'desc');

        return view('livewire.owner.show-pump-events', ['reports' => $reports->paginate(12)]);
    }
}
