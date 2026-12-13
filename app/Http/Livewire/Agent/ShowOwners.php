<?php

namespace App\Http\Livewire\Agent;

use App\Models\AgriEstimate;
use App\Models\DropAcceptOwner;
use App\Models\Hole;
use App\Models\ListRequest;
use App\Models\Owner;
use App\Models\OwnerNafaghe;
use App\Models\Piece;
use App\Models\SellWater;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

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

    public function updatingHid()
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

        OwnerNafaghe::query()->where('oid', $owner->id)->get();
        DropAcceptOwner::query()->where('owner_id', $owner->id)->get();
        Piece::query()->where('owner_id', $owner->id)->get();
        AgriEstimate::query()->where('oid', $owner->id)->get();
        ListRequest::query()->where('owid', $owner->id)->get();
        SellWater::query()->where('owid', $owner->id)->get();

        $owner->delete();

        DB::commit();
    }

    public function render()
    {
        $owners = Owner::query()
            ->whereIn('hid', auth()->user()->agent->getHoleIds())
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
        $holes = Hole::query()
            ->whereIn('id', auth()->user()->agent->getHoleIds());


        return view('livewire.agent.show-owners', [

            'owners' => $owners->paginate(12),
            'holes' => $holes->get(),
        ]);

    }
}
