<?php

namespace App\Http\Livewire\Owner;

use App\Models\OwnerNafaghe;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Livewire\WithPagination;

class ShowNafaghe extends Component
{
    use WithPagination;

    public function render()
    {

        $nafaghes = OwnerNafaghe::query()
            ->where('oid', SessionManager::getOwnerId())
            ->where('hole_id', SessionManager::getHoleId())
            ->orderBy('id', 'desc');


        return view('livewire.owner.show-nafaghe', [
            'nafaghes' => $nafaghes->paginate(12),
        ]);
    }
}
