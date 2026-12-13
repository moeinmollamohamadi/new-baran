<?php

namespace App\Listeners\Notification;

use App\Events\Device\MinSoilHumidityDetected;
use App\Models\Hole;
use App\Models\Piece;
use Illuminate\Support\Carbon;
use Kavoshgaran\Services\NotificationService;

class SendMinSoilHumidityNotifications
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
     * @param MinSoilHumidityDetected $event
     * @return void
     */
    public function handle(MinSoilHumidityDetected $event)
    {
        $hole = Hole::query()->find( $event->hole_id);
        $piece = Piece::query()->find( $event->piece_id);
        $rotobat=$event->rotobat;
        $delay = Carbon::parse($event->timestamp)->format('H:i');

        if (!$hole) return;
        if (!$piece) return;

        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::minSoilHumidityEvent($id, $piece['Name'],$delay,$rotobat);
        }
    }
}
