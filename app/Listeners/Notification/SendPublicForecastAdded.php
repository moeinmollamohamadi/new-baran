<?php

namespace App\Listeners\Notification;

use App\Events\PublicForecast\PublicForecastAdded;
use App\Models\Agricul;
use App\Models\ForecastAgriculPublic;
use App\Models\User;
use Kavoshgaran\Notification\NotificationMaker;

class SendPublicForecastAdded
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

    public function handle(PublicForecastAdded $event)
    {
        $forecast = ForecastAgriculPublic::query()->find($event->forecast_id);

        $agName = Agricul::query()->find($forecast->agricul_id)->getName();
        $text = "$agName یک پیش بینی عمومی جدید ثبت کرده است. لطفا برای بررسی و تائید یا رد آن اقدام نمایید.";

        NotificationMaker::make(User::getOrCreateUserRecord('09133922491')->id, 2076, $text)->register();

    }
}
