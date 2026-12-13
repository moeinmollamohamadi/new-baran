<?php

namespace App\Providers;

use App\Events\Admin\APIHoleAdded;
use App\Events\Admin\APIHoleRemoved;
use App\Events\Admin\HoleGifUpdated;
use App\Events\Admin\HoleVideoUpdated;
use App\Events\Advice\AdviceAccepted;
use App\Events\Advice\AdviceAdded;
use App\Events\CompanyAPI\APIHoleAccepted;
use App\Events\Device\AcPumpSwinged;
use App\Events\Device\AcPumpTurnedOff;
use App\Events\Device\AcPumpTurnedOn;
use App\Events\Device\AcTurnedOff;
use App\Events\Device\AcTurnedOn;
use App\Events\Device\FullWaterLevelDetected;
use App\Events\Device\LowWaterLevelDetected;
use App\Events\Device\MaxLightDetected;
use App\Events\Device\MaxPressureDetected;
use App\Events\Device\MaxRadiationDetected;
use App\Events\Device\MaxRotobatDetected;
use App\Events\Device\MaxTempDetected;
use App\Events\Device\MaxWindSpeedDetected;
use App\Events\Device\MinBatteryChargeDetected;
use App\Events\Device\MinBatteryChargeDetectedPump;
use App\Events\Device\MinSimCreditDetected;
use App\Events\Device\MinSoilHumidityDetected;
use App\Events\Device\NewRotobatReceived;
use App\Events\Device\NewTempReceived;
use App\Events\Device\NewWindSpeedReceived;
use App\Events\Device\PumpTurnedOff;
use App\Events\Device\PumpTurnedOn;
use App\Events\Device\RainBeginDetected;
use App\Events\Device\RainEndDetected;
use App\Events\Device\RepairTurnedOff;
use App\Events\Device\RepairTurnedOn;
use App\Events\Device\TempRange0to7Detected;
use App\Events\Device\TempUnderZeroDetected;
use App\Events\Device\UnauthorizedEntryDetected;
use App\Events\Device\UnderZeroTempSoil;
use App\Events\Device\WindChangeDirection;
use App\Events\GrowLevelChangedEvent;
use App\Events\Invoice\InvoiceCreated;
use App\Events\OnlineLearning\OnlineLearningAccepted;
use App\Events\OnlineLearning\OnlineLearningAdded;
use App\Events\Owner\RequestAdded;
use App\Events\PublicForecast\PublicForecastAccepted;
use App\Events\PublicForecast\PublicForecastAdded;
use App\Events\Schedule\PestCensusEnded;
use App\Events\Schedule\PestCensusStarted;
use App\Events\TechnicalForecast\TechnicalForecastAccepted;
use App\Events\TechnicalForecast\TechnicalForecastAdded;
use App\Events\WrongPasswordEnteredEvent;
use App\Listeners\Invoice\SaveInvoiceInHesabfa;
use App\Listeners\Notification\SendAcPumpTurnedOffNotifications;
use App\Listeners\Notification\SendAcSwingedNotifications;
use App\Listeners\Notification\SendAcTurnedOffNotifications;
use App\Listeners\Notification\SendAcTurnedOnNotifications;
use App\Listeners\Notification\SendAdviceAcceptedNotification;
use App\Listeners\Notification\SendAdviceAddedNotification;
use App\Listeners\Notification\SendAPIHoleAccepted;
use App\Listeners\Notification\SendAPIHoleAdded;
use App\Listeners\Notification\SendAPIHoleRemoved;
use App\Listeners\Notification\SendFullWaterLevelNotifications;
use App\Listeners\Notification\SendGrowLevelChangedNotification;
use App\Listeners\Notification\SendHoleGifUpdated;
use App\Listeners\Notification\SendHoleVideoUpdated;
use App\Listeners\Notification\SendLowWaterLevelNotifications;
use App\Listeners\Notification\SendMaxLightNotifications;
use App\Listeners\Notification\SendMaxPressureNotifications;
use App\Listeners\Notification\SendMaxRadiationNotifications;
use App\Listeners\Notification\SendMaxRotobatNotifications;
use App\Listeners\Notification\SendMaxTempNotifications;
use App\Listeners\Notification\SendMaxWindSpeedNotifications;
use App\Listeners\Notification\SendMinBatteryChargeNotifications;
use App\Listeners\Notification\SendMinBatteryChargePumpNotifications;
use App\Listeners\Notification\SendMinSimCreditNotifications;
use App\Listeners\Notification\SendMinSoilHumidityNotifications;
use App\Listeners\Notification\SendOnlineLearningAccepted;
use App\Listeners\Notification\SendOnlineLearningAdded;
use App\Listeners\Notification\SendPublicForecastAccepted;
use App\Listeners\Notification\SendPublicForecastAdded;
use App\Listeners\Notification\SendPumpTurnedOffNotifications;
use App\Listeners\Notification\SendPumpTurnedOnNotifications;
use App\Listeners\Notification\SendRainBeginNotifications;
use App\Listeners\Notification\SendRainDetectedNotifications;
use App\Listeners\Notification\SendAcPumpTurnedOnNotifications;
use App\Listeners\Notification\SendRainEndNotifications;
use App\Listeners\Notification\SendRepairTurnedOffNotifications;
use App\Listeners\Notification\SendRepairTurnedOnNotifications;
use App\Listeners\Notification\SendTechnicalForecastAccepted;
use App\Listeners\Notification\SendTechnicalForecastAdded;
use App\Listeners\Notification\SendTempRange0to7Notifications;
use App\Listeners\Notification\SendTempUnderZeroNotifications;
use App\Listeners\Notification\SendUnauthorizedEntryNotifications;
use App\Listeners\Notification\SendUnderZeroTempSoilNotifications;
use App\Listeners\Notification\SendWindChangeDirectionNotifications;
use App\Listeners\Owner\ProcessOwnerRequestListener;
use App\Listeners\Pest\ResetSumGDDToZero;
use App\Listeners\Pest\SetPestAtCensus;
use App\Listeners\Pest\ShiftCensusPeriodToNextYear;
use App\Listeners\Pest\UnsetPestAtCensus;
use App\Listeners\SendWrongPasswordNotifyListener;
use App\Listeners\UpdatePieceLevelListener;
use App\Listeners\WaterTurn\ShiftWaterTurnAfterAcTurnedOn;
use App\Listeners\WaterTurn\ShiftWaterTurnAfterPumpTurnedOn;
use App\Listeners\WaterTurn\ShiftWaterTurnAfterRepairTurnedOff;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [

        APIHoleRemoved::class => [
            SendAPIHoleRemoved::class
        ],
        APIHoleAdded::class => [
            SendAPIHoleAdded::class
        ],

        InvoiceCreated::class => [
            SaveInvoiceInHesabfa::class
        ],


        // Device
        NewTempReceived::class => [

        ],
        NewWindSpeedReceived::class => [

        ],
        NewRotobatReceived::class => [

        ],

        PumpTurnedOn::class => [
            ShiftWaterTurnAfterPumpTurnedOn::class,
            SendPumpTurnedOnNotifications::class,
        ],

        PumpTurnedOff::class => [
            SendPumpTurnedOffNotifications::class,
        ],

        AcPumpTurnedOn::class => [
            SendAcPumpTurnedOnNotifications::class,
        ],
        AcPumpTurnedOff::class => [
            SendAcPumpTurnedOffNotifications::class,
        ],

        AcPumpSwinged::class => [
            SendAcSwingedNotifications::class,
        ],
        MinBatteryChargeDetectedPump::class => [
            SendMinBatteryChargePumpNotifications::class,
        ],

        AcTurnedOn::class => [
//            ShiftWaterTurnAfterAcTurnedOn::class,
            SendAcTurnedOnNotifications::class,
        ],

        AcTurnedOff::class => [
            SendAcTurnedOffNotifications::class,
        ],
        TempRange0to7Detected::class => [
            SendTempRange0to7Notifications::class,
        ],

        RepairTurnedOn::class => [
            SendRepairTurnedOnNotifications::class,
        ],

        RepairTurnedOff::class => [
            ShiftWaterTurnAfterRepairTurnedOff::class,
            SendRepairTurnedOffNotifications::class,
        ],


        UnauthorizedEntryDetected::class => [
            SendUnauthorizedEntryNotifications::class,
        ],
        MaxWindSpeedDetected::class => [
            SendMaxWindSpeedNotifications::class,
        ],
        WindChangeDirection::class => [
            SendWindChangeDirectionNotifications::class,
        ],

        MaxTempDetected::class => [
            SendMaxTempNotifications::class,
        ],

        TempUnderZeroDetected::class => [
            SendTempUnderZeroNotifications::class,
        ],

        MinBatteryChargeDetected::class => [
            SendMinBatteryChargeNotifications::class,
        ],

        MinSoilHumidityDetected::class => [
            SendMinSoilHumidityNotifications::class,
        ],
        UnderZeroTempSoil::class => [
            SendUnderZeroTempSoilNotifications::class,
        ],
        LowWaterLevelDetected::class => [
            SendLowWaterLevelNotifications::class,
        ],
        FullWaterLevelDetected::class => [
            SendFullWaterLevelNotifications::class,
        ],

        MaxRotobatDetected::class => [
            SendMaxRotobatNotifications::class,
        ],

        MaxPressureDetected::class => [
            SendMaxPressureNotifications::class,
        ],

        MaxLightDetected::class => [
            SendMaxLightNotifications::class,
        ],

        MaxRadiationDetected::class => [
            SendMaxRadiationNotifications::class,
        ],

        MinSimCreditDetected::class => [
            SendMinSimCreditNotifications::class,
        ],

        RainBeginDetected::class => [
            SendRainBeginNotifications::class,
        ],

        RainEndDetected::class => [
            SendRainEndNotifications::class,
        ],

        // End Device

        // Schedule

        PestCensusStarted::class => [
            SetPestAtCensus::class,
        ],

        PestCensusEnded::class => [
            UnsetPestAtCensus::class,
            ShiftCensusPeriodToNextYear::class,
            ResetSumGDDToZero::class,
        ],

        // End schedule

        // Admin
        HoleGifUpdated::class => [
            SendHoleGifUpdated::class,
        ],

        HoleVideoUpdated::class => [
            SendHoleVideoUpdated::class,
        ],
        // End admin

        // Company API
        APIHoleAccepted::class => [
            SendAPIHoleAccepted::class,
        ],
        // End Company API

        AdviceAdded::class => [
            SendAdviceAddedNotification::class,
        ],

        AdviceAccepted::class => [
            SendAdviceAcceptedNotification::class,
        ],

        TechnicalForecastAdded::class => [
            SendTechnicalForecastAdded::class,
        ],

        PublicForecastAdded::class => [
            SendPublicForecastAdded::class,
        ],

        PublicForecastAccepted::class => [
            SendPublicForecastAccepted::class,
        ],

        TechnicalForecastAccepted::class => [
            SendTechnicalForecastAccepted::class,
        ],

        OnlineLearningAdded::class => [
            SendOnlineLearningAdded::class,
        ],

        OnlineLearningAccepted::class => [
            SendOnlineLearningAccepted::class,
        ],

        GrowLevelChangedEvent::class => [
            UpdatePieceLevelListener::class,
            SendGrowLevelChangedNotification::class,
        ],

        RequestAdded::class => [ProcessOwnerRequestListener::class],
        WrongPasswordEnteredEvent::class => [SendWrongPasswordNotifyListener::class],
    ];

    public function boot()
    {
        //
    }
}
