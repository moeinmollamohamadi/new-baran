<?php

namespace App\Http\Livewire\Owner;

use App\Models\ab_histoty;
use App\Models\AbPieces;
use App\Models\Owner;
use App\Models\Piece;
use Carbon\CarbonInterval;
use Hekmatinasser\Verta\Verta;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;

class ShowDivisionAb extends Component
{
    public function render()
    {
        $ab_histories = ab_histoty::query()
            ->where('oid', SessionManager::getOwnerId())
            ->orderBy('Created_at', 'desc')
            ->where('Created_at', '>', Verta::createJalaliDate(null, 1, 1)->datetime());

        $piece_id=Piece::query()->where('owner_id', SessionManager::getOwnerId())->pluck('id');
        $ab_piece = AbPieces::query()->whereIn('piece_id', $piece_id)->get();


        return view('livewire.owner.show-division-ab',
            [
                'ab_histories' => $ab_histories->paginate(12),
                'ab_piece' => $ab_piece,
                'owner' => Owner::query()->find(SessionManager::getOwnerId()),
                'HourSum' => Owner::query()->find(SessionManager::getOwnerId())->HourSum,

            ]);
    }
    function decimalToHoursMinutes($decimalHours) {

        $minutes=$decimalHours*60;
        $time = intdiv($minutes, 60).':'. ($minutes % 60);
        return $time;

    }

}
