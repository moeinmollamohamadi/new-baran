<?php

namespace App\Listeners\Notification;

use App\Events\TechnicalForecast\TechnicalForecastAccepted;
use App\Models\ForecastAgriculTechnical;
use App\Models\Hole;
use App\Models\Notification;
use App\Models\User;

class SendTechnicalForecastAccepted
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

    public function handle(TechnicalForecastAccepted $event)
    {
        $forecast = ForecastAgriculTechnical::query()->find($event->forecast_id);

        $hole = Hole::query()->find($forecast->hole_id);

        $agName = $forecast->agricul->getName();
        $date = verta($forecast->date)->formatDate();
        $phones = $hole->owners()->pluck('Mobile1');

        $text = "برای ایستگاه";
        $text .= " {$hole->Name} ";
        $text .= "پیش بینی {$forecast->type} توسط کارشناس";
        $text .= " {$agName} ";
        $text .= "برای تاریخ $date ";
        $text .= "ثبت شد.";

        $user_ids = User::query()->whereIn('mobile', $phones)->pluck('id');

        foreach ($user_ids as $id) Notification::addInfo($id, $text, 'ثبت توصیه', null, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
    }
}
