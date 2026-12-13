<?php

namespace App\Listeners\Notification;

use App\Events\PublicForecast\PublicForecastAccepted;
use App\Models\ForecastAgriculPublic;
use App\Models\Hole;
use App\Models\Notification;
use App\Models\User;

class SendPublicForecastAccepted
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

    public function handle(PublicForecastAccepted $event)
    {
        $forecast = ForecastAgriculPublic::query()->find($event->forecast_id);

        $hole = Hole::query()->find($forecast->hole_id);

        $agName = $forecast->agricul->getName();
        $date = verta($forecast->date)->formatDate();
        $phones = $hole->owners()->pluck('Mobile1');

        $text = "برای ایستگاه";
        $text .= " {$hole->Name} ";
        $text .= "یک پیش بینی عمومی جدید توسط کارشناس";
        $text .= " {$agName} ";
        $text .= "برای تاریخ";
        $text .= "$date";
        $text .= "ثبت شد.";

        $user_ids = User::query()->whereIn('mobile', $phones)->pluck('id');

        foreach ($user_ids as $id) Notification::addInfo($id, $text, 'ثبت پیش بینی عمومی ', null, date('Y-m-d H:i:s'));
    }
}
