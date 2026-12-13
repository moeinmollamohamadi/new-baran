<?php

namespace App\Listeners\Notification;

use App\Events\Device\RepairTurnedOn;
use App\Models\Hole;
use Kavoshgaran\Services\NotificationService;

class SendRepairTurnedOnNotifications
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
     * @param RepairTurnedOn $event
     * @return void
     */
    public function handle(RepairTurnedOn $event)
    {
        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();

        if (!$hole) return;

        $ids = [];

        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            NotificationService::repairOnEvent($id, $hole['Name']);
            $ids[] = $id;
        }

        foreach ($hole->agents()->join('users', 'agents.Mobile', 'users.mobile')->pluck('users.id') as $id) {
            if (!in_array($id, $ids)) {
                NotificationService::repairOnEvent($id, $hole['Name']);
                $ids[] = $id;
            }
        }
    }
}
