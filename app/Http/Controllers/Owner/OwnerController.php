<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\Piece;
use Kavoshgaran\Session\SessionManager;
use function auth;


class OwnerController extends Controller
{
    public function SetHole(Hole $hole, Owner $owner, Piece $piece)
    {

        $ids = auth()->user()->owners()->pluck('id')->toArray();
        $id = auth()->user()->ownerAgents()->value('id');

        if (!in_array($owner->id, $ids) && !$owner->id == $id) {

            session()->flash('alert', "شما مالک این چاه نیستید! لطفا ایستگاه دیگری انتخاب کنید.");

            return redirect()->back();
        }

        SessionManager::setHoleId($hole->id);
        SessionManager::setOwnerId($owner->id);
        SessionManager::setPieceId($piece->id);

        return redirect()->route('nOwner.dashboard');

    }
}

