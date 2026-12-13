<?php

namespace App\Http\Livewire\Owner;

use App\Models\Hole;
use App\Models\ListRequest;
use App\Models\ListResponse;
use App\Models\OwRequest;
use App\Models\SellWater;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Livewire\WithPagination;

class ShowWaterTransactions extends Component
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

    public function mount()
    {
        $this->hid = SessionManager::getHoleId();
    }

    public function loadAnswer($reqid)
    {

        $res = ListResponse::query()
            /*            ->select('txtres', 'file_add')*/
            ->where('reqid', $reqid)
            /*            ->where('owid', SessionManager::getOwner())
                        ->join('listrequests', 'listresponses.reqid', '=', 'listrequests.id')*/
            ->first();

        return $res;
    }

    public function render()
    {

        $holes = Hole::query()
            ->where('id', SessionManager::getHoleId());

        $Water_sellers = SellWater::query()
            ->where('hid', SessionManager::getHoleId())
            /*            ->whereDate('created_at','>',now()->subWeeks(1)->format("Y-m-d"))*/
            ->orderBy('id', 'desc');

        $request = OwRequest::query()
            ->where('is_enabled', 1)
            ->where('title', 'درخواست خريد آب')
            ->first();

        $requests = ListRequest::query()
            ->select('listrequests.id as reqid', 'agri_id', 'hid', 'title', 'listrequests.created_at as cdate', 'isSeen', 'Price', 'Zaman', 'is_anwsered')
            ->where('hid', SessionManager::getHoleId())
            ->where('owid', SessionManager::getOwnerId())
            ->where('reqtypeid', $request->id)
            ->join('owrequests', 'owrequests.id', '=', 'listrequests.reqtypeid')
            ->orderBy('created_at', 'desc')->get();


        if ($this->hid) $Water_sellers->where('hid', $this->hid);
        return view('livewire.owner.show-water-transactions', [
            'water_sellers' => $Water_sellers->paginate(12),
            'holes' => $holes->get(),
            'requests' => $requests,
        ]);
    }
}
