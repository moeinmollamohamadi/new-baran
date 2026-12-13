<?php

namespace App\Listeners\Notification;

use App\Events\Device\PumpTurnedOn;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Services\NotificationService;

class SendPumpTurnedOnNotifications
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
     * @param PumpTurnedOn $event
     * @return void
     */
    public function handle(PumpTurnedOn $event)
    {


        $time = $event->time_off;

        $pump=DevicesControlPump::query()->find($event->pump_id);
        if (!$pump) return;
        $hole = Hole::query()->find($pump->hole_id);
        if (!$hole) return;

        $ids = [];

        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::pumpOnEvent($id, $hole['Name'],$time);
            $ids[] = $id;
        }

        foreach ($hole->owners()->join('users', 'owners.Mobile2', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::pumpOnEvent($id, $hole['Name'],$time);
            $ids[] = $id;
        }

        foreach ($hole->agents()->join('users', 'agents.Mobile', 'users.mobile')->pluck('users.id') as $id) {
            if (!in_array($id, $ids)) {
                NotificationService::pumpOnEvent($id, $hole['Name'],$time);
                $ids[] = $id;
            }
        }
    }
}
