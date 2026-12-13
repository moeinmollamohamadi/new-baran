<?php

namespace App\Listeners\Notification;

use App\Events\Device\MinSimCreditDetected;
use App\Models\Hole;
use App\Models\User;
use Kavoshgaran\Services\NotificationService;

class SendMinSimCreditNotifications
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
     * @param MinSimCreditDetected $event
     * @return void
     */
    public function handle(MinSimCreditDetected $event)
    {
        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();

        if (!$hole) return;

        foreach (User::permission('admin-edit-devices')->pluck('id') as $id) {
            NotificationService::minSimCreditEvent($id, $hole['id'], $hole['Name'], $event->remain);
        }
    }
}
