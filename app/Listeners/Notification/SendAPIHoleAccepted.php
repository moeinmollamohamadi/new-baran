<?php

namespace App\Listeners\Notification;

use App\Events\CompanyAPI\APIHoleAccepted;
use App\Models\CopmpanyApi;
use App\Models\Hole;
use App\Models\User;
use Kavoshgaran\Notification\NotificationMaker;

class SendAPIHoleAccepted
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
     * @param APIHoleAccepted $event
     * @return void
     */
    public function handle(APIHoleAccepted $event)
    {
        $hole = Hole::query()->find($event->hole_id);
        $api = CopmpanyApi::query()->find($event->api_id);

        if (!$hole || !$api) return;

        $text = "امکان دسترسی به ایستگاه ";
        $text .= $hole->Name;
        $text .= " توسط ";
        $text .= $api->name;
        $text .= " پذیرفته شد.";

        $user = User::getOrCreateUserRecord('09133922491');

        NotificationMaker::make($user->id, 8000, $text)->register();
    }
}
