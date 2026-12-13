<?php

namespace App\Http\Livewire\Admin;

use App\Models\AgriEstimate;
use App\Models\DropAcceptOwner;
use App\Models\ListRequest;
use App\Models\Owner;
use App\Models\OwnerNafaghe;
use App\Models\Piece;
use App\Models\SellWater;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ShowOwners extends Component
{
    use WithPagination;

    public $hid = null;
    public string $search = '';
    protected $queryString = ['page', 'hid'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function toggleActivation(Owner $owner)
    {
        $owner->toggleActivation();
    }

    public function acceptNafaghe(Owner $owner)
    {
        $owner->update(['Scan_Nafaghe_Is_Ok' => 1]);
    }

    public function delete(Owner $owner)
    {
        DB::beginTransaction();

        OwnerNafaghe::query()->where('oid', $owner->id)->delete();
        DropAcceptOwner::query()->where('owner_id', $owner->id)->delete();
        Piece::query()->where('owner_id', $owner->id)->delete();
        AgriEstimate::query()->where('oid', $owner->id)->delete();
        ListRequest::query()->where('owid', $owner->id)->delete();
        SellWater::query()->where('owid', $owner->id)->delete();

        $owner->delete();

        DB::commit();
    }

    public function render()
    {
        $owners = Owner::query()
            ->select('id','HourSum', 'DateAbBadi', 'Lname', 'Name', 'Mobile1', 'Scan_Nafaghe_Is_Ok', 'hid', 'IsActive', 'created_at')
            ->orderBy('id', 'desc')
            ->with('hole');

        if ($this->hid) $owners->where('hid', $this->hid);

        if ($this->search) {
            $owners->where(function ($query) {

                $query->where('Name', 'like', "%$this->search%")
                    ->orWhere('Lname', 'like', "%$this->search%")
                    ->orWhere('Mobile1', 'like', "%$this->search%")
                    ->orWhere('Mobile2', 'like', "%$this->search%");
            });
        }

        return view('livewire.admin.show-owners', [

            'owners' => $owners->paginate(30),
        ])
            ->layout('layouts.tailwind-admin');

    }
}
