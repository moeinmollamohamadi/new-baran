<?php

namespace App\Listeners\Notification;

use App\Events\Device\MinBatteryChargeDetected;
use App\Models\Hole;
use App\Models\User;
use Kavoshgaran\Services\NotificationService;

class SendMinBatteryChargeNotifications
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
     * @param MinBatteryChargeDetected $event
     * @return void
     */
    public function handle(MinBatteryChargeDetected $event)
    {
        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();

        if (!$hole) return;

        $ids = [];

        foreach (User::permission('admin-edit-devices')->pluck('id') as $id) {
            NotificationService::minBatteryChargeEvent($id, $hole['id'], $hole['Name']);
            $ids[] = $id;
        }

        foreach ($hole->owners()->join('users', 'owners.Mobile1', 'users.mobile')->pluck('users.id') as $id) {
            if (!in_array($id, $ids)) {
                NotificationService::minBatteryChargeEvent($id, $hole['id'], $hole['Name']);
                $ids[] = $id;
            }
        }

        foreach ($hole->agents()->join('users', 'agents.Mobile', 'users.mobile')->pluck('users.id') as $id) {
            if (!in_array($id, $ids)) {
                NotificationService::minBatteryChargeEvent($id, $hole['id'], $hole['Name']);
                $ids[] = $id;
            }
        }
    }
}
