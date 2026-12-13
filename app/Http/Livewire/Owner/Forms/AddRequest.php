<?php

namespace App\Http\Livewire\Owner\Forms;

use App\Events\Owner\RequestAdded;
use App\Models\Agricul;
use App\Models\Agrihole;
use App\Models\ListRequest;
use App\Models\Owner;
use App\Models\OwRequest;
use App\Models\Piece;
use Carbon\Carbon;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;

class AddRequest extends Component
{
    public $agri_id;
    public $req_id;
    public $piece_id;
    public $show = 0;

    public function mount()
    {
        $this->piece_id = SessionManager::getPieceId();
    }

    public function updated()
    {
        $this->validate();
    }

    public function store()
    {

        $this->validate();


        $hole_id = Piece::query()->where('id', $this->piece_id)->value('hole_id');
        $owner_id = SessionManager::getOwnerId();


        $count = 0;

        $nameReq = OwRequest::query()->find($this->req_id)->title;

        if ($nameReq == 'درخواست بازديد كارشناس كشاورزي') {
            $this->emitSelf('show');

            $validatedData = $this->validate([
                'agri_id' => 'required'
            ]);
        }

        $owner = Owner::query()->find($owner_id);

        $old48hs = ListRequest::query()->where('owid', $owner_id)->where('reqtypeid', $this->req_id)->where('hid', $hole_id)->where('is_anwsered', 0)->get();

        foreach ($old48hs as $old48h) {
            $createdAt = Carbon::parse($old48h['created_at']);
            if ($createdAt->diffInHours(now()) < 48) {
                session()->flash('error', 'درخواست مشابه در 48 ساعت اخیر وجود دارد');
                $this->redirectRoute('nOwner.add-request');
                $count++;
            }
        }

        if (!$count) {

            $newreq = new ListRequest();
            $newreq->reqtypeid = $this->req_id;
            $newreq->owid = $owner_id;
            $newreq->hid = $hole_id;
            $newreq->piece_id = SessionManager::getPieceId();
            $newreq->agri_id = $this->agri_id ?? null;

            $newreq->save();

            event(new RequestAdded($newreq));

            if (isset($newreq)) {

                $text = "درخواست
         {$nameReq}
         با موفقیت ثبت شد و به کارشناس مربوطه ارجاع گردید.";

                sendSMS([$owner->Mobile1], $text);

                $this->redirect(route('nOwner.requests'));
            } else {

                session()->flash('error', 'متاسفانه ثبت درخواست با شکست روبرو شد.');
                $this->redirectRoute('nOwner.add-request');
            }

        }


    }

    public function render()
    {
        $allRequest = OwRequest::query()
            ->where('is_enabled', 1)
            ->get();

        if ($this->req_id) {
            $nameReq = OwRequest::query()->find($this->req_id)->title;
            if ($nameReq == 'درخواست بازديد كارشناس كشاورزي') {
                $this->show = 1;

            } else
                $this->show = 0;
        }


        $agris = $this->agris(SessionManager::getHoleId());
        return view('livewire.owner.forms.add-request',
            [
                'agris' => $agris,
                'requests' => $allRequest,
            ]
        )->layout('layouts.tailwind-owner');
    }

    private function agris($hid)
    {
        $agris = Agrihole::
        select('agid')
            ->where('hid', $hid)
            ->get();

        return Agricul::query()->whereIn('id', $agris)->get();
    }

    protected function getRules(): array
    {
        return [
            'req_id' => 'required',
            /*            'hole_id' => 'required',*/
            /*            'agri_id' => 'required',*/
        ];
    }
}
