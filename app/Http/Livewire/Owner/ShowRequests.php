<?php

namespace App\Http\Livewire\Owner;

use App\Models\ListRequest;
use App\Models\ListResponse;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Livewire\WithPagination;

class ShowRequests extends Component
{

    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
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
        $requests = ListRequest::query()
            ->select('listrequests.id as reqid', 'agri_id', 'hid', 'title', 'listrequests.created_at as cdate', 'isSeen', 'Price', 'Zaman', 'is_anwsered')
            ->where('hid', SessionManager::getHoleId())
            ->where('owid', SessionManager::getOwnerId())
            ->join('owrequests', 'owrequests.id', '=', 'listrequests.reqtypeid')
            ->orderBy('created_at', 'desc');

        $requests_isSeen = ListRequest::query()
            ->where('hid', SessionManager::getHoleId())
            ->where('owid', SessionManager::getOwnerId())
            ->where('isSeen', 0)
            ->get();

        foreach ($requests_isSeen as $request) {
            $request->isSeen = 1;
            $request->save();
        }


        return view('livewire.owner.show-requests', ['requests' => $requests->paginate(12)]);
    }
}
