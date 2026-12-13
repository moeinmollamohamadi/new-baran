<?php

namespace App\Listeners\Notification;

use App\Events\TechnicalForecast\TechnicalForecastAdded;
use App\Models\Agricul;
use App\Models\ForecastAgriculTechnical;
use App\Models\User;
use Kavoshgaran\Notification\NotificationMaker;

class SendTechnicalForecastAdded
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

    public function handle(TechnicalForecastAdded $event)
    {
        $forecast = ForecastAgriculTechnical::query()->find($event->forecast_id);

        $agName = Agricul::query()->find($forecast->agricul_id)->getName();
        $text = "$agName یک پیش بینی تخصصی جدید ثبت کرده است. لطفا برای بررسی و تائید یا رد آن اقدام نمایید.";

        NotificationMaker::make(User::getOrCreateUserRecord('09133922491')->id, 2075, $text)->register();

    }
}
