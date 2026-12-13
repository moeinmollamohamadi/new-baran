<?php

namespace App\Listeners\Notification;

use App\Events\Device\MinSoilHumidityDetected;
use App\Events\Device\UnderZeroTempSoil;
use App\Models\Hole;
use App\Models\Piece;
use Illuminate\Support\Carbon;
use Kavoshgaran\Services\NotificationService;

class SendUnderZeroTempSoilNotifications
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param UnderZeroTempSoil $event
     * @return void
     */
    public function handle(UnderZeroTempSoil $event)
    {
        $hole = Hole::query()->find( $event->hole_id);
        $piece = Piece::query()->find( $event->piece_id);
        $temp=$event->temp;
        $delay = Carbon::parse($event->timestamp)->format('H:i');

        if (!$hole) return;
        if (!$piece) return;

        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::UnderZeroTempSoil($id, $piece['Name'],$delay,$temp);
        }
    }
}
