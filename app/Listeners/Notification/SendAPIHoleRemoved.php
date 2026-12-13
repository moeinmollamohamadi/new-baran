<?php

namespace App\Listeners\Notification;

use App\Events\Admin\APIHoleRemoved;
use App\Models\CopmpanyApi;
use App\Models\Hole;
use App\Models\User;
use Kavoshgaran\Notification\NotificationMaker;

class SendAPIHoleRemoved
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
     * @param APIHoleRemoved $event
     * @return void
     */
    public function handle(APIHoleRemoved $event)
    {
        $hole = Hole::query()->find($event->hole_id);
        $api = CopmpanyApi::query()->find($event->api_id);

        if (!$hole || !$api) return;

        $text = "امکان دسترسی به ایستگاه ";
        $text .= $hole->Name;
        $text .= "از شما گرفته شد. ";

        $user = User::getOrCreateUserRecord($api->contact_mobile);

        NotificationMaker::make($user->id, 1032, $text)->register();
    }
}
