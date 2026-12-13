<?php

namespace App\Listeners\Notification;

use App\Events\Admin\APIHoleAdded;
use App\Models\CopmpanyApi;
use App\Models\Hole;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kavoshgaran\Notification\NotificationMaker;

class SendAPIHoleAdded implements ShouldQueue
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
     * @param APIHoleAdded $event
     * @return void
     */
    public function handle(APIHoleAdded $event)
    {
        $hole = Hole::query()->find($event->hole_id);
        $api = CopmpanyApi::query()->find($event->api_id);

        if (!$hole || !$api) return;

        $text = "امکان دسترسی به ایستگاه ";
        $text .= $hole->Name;
        $text .= " برای شما ایجاد گردید.";

        $user = User::getOrCreateUserRecord($api->contact_mobile);

        NotificationMaker::make($user->id, 1031, $text)->register();
    }
}
