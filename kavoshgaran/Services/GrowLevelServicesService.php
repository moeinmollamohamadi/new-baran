<?php

namespace Kavoshgaran\Services;

use App\Models\Hole;
use App\Models\Owner;
use App\Models\PestProduct;
use App\Models\Piece;
use App\Models\ProductGrowLevel;
use DateTimeImmutable;
use Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator;
use Kavoshgaran\Notification\NotificationMaker;

class GrowLevelServicesService
{
    public static function runWeeklyPestPossibilityCheck(): void
    {
        foreach (Piece::query()->whereHasLevelService('weekly_pest_by_gdd_alert')->cursor() as $piece) {
            dispatch(function () use ($piece) {

                $hole = $piece->hole;

                if (!$hole) return;

                $alerts = "";
                $should = false;
                foreach (PestService::getPossibilities($piece, now()) as $ps) {
                    if ($ps->possibility >= 0.5) {
                        $perc = round($ps->possibility * 100, 0);
                        $alerts .= "${ps['pest']['name']}: ${$perc}%" . "\n";
                        $should = true;
                    }
                }

                if ($should) {
                    $pname = $piece['Name'];
                    $hname = $piece->hole['Name'];

                    $txt = "برای باغ $pname از ایستگاه $hname احتمال طغیان آفات زیر وجود دارد:\n";
                    $txt .= $alerts;

                    NotificationMaker::make($piece->owner->user->id, 2081, $txt)->register();
                }
            });
        }
    }

    public static function runDailyPestPossibilityCheck(): void
    {
        foreach (Piece::query()->whereHasLevelService('daily_pest_by_gdd_alert')->cursor() as $piece) {
            dispatch(function () use ($piece) {
                $hole = $piece->hole;

                if (!$hole) return;

                foreach (PestProduct::query()->where('product_id', $piece['product_id'])->get() as $pest_product) {
                    $yesterday = PestService::getPestProductPossibility($pest_product, $piece, now()->subDay());
                    $today = PestService::getPestProductPossibility($pest_product, $piece, now());

                    if ($yesterday < 0.5 && $today >= 0.5) {
                        $pname = $piece['Name'];
                        $hname = $piece->hole['Name'];
                        $ppname = $pest_product->pest->name;
                        $perc = round($today * 100, 0);


                        $txt = "برای باغ $pname از ایستگاه $hname احتمال طغیان آفت $ppname به {$perc}٪ رسیده است.";

                        NotificationMaker::make($piece->owner->user->id, 2082, $txt)->register();
                    }
                }
            });
        }
    }

    public static function runDailyPestReportCheck(): void
    {
        foreach (Piece::query()->whereHasLevelService('daily_pest_report_alert')->cursor() as $piece) {
            dispatch(function () use ($piece) {
                $hole = $piece->hole;

                if (!$hole) return;

                foreach (PestProduct::query()->where('product_id', $piece['product_id'])->get() as $pest_product) {
                    $yesterday = PestService::getPestProductReportPossibility($pest_product, $piece, now()->subDay());
                    $today = PestService::getPestProductReportPossibility($pest_product, $piece, now());

                    if ($yesterday < 0.25 && $today >= 0.25) {
                        $pname = $piece['Name'];
                        $hname = $piece->hole['Name'];
                        $ppname = $pest_product->pest->name;

                        $txt = "برای باغ $pname از ایستگاه $hname سابقه طغیان آفت $ppname وجود دارد.";

                        NotificationMaker::make($piece->owner->user->id, 2083, $txt)->register();
                    }
                }
            });
        }
    }

    public static function runWeeklyLowTempFrostbiteCheck(): void
    {
        foreach (Piece::query()->whereHasLevelService('weekly_low_temp_frostbite_forecast')->cursor() as $piece) {

            dispatch(function () use ($piece) {

                $hole = $piece->hole;

                if (!$hole) return;

                $txt = "احتمال سرمازدگی براثر کاهش دما در حوالی ایستگاه {$hole['Name']} در چهار روز آینده می باشد:";

                $temp_sarma = $piece->level()->value('sarmazadegi_temp');

                $should = false;

                for ($i = 1; $i < 5; $i++) {

                    $dt = today()->addDays($i);
                    $temperatureLow = $hole->forecastDaily($dt->toDateTimeImmutable())['min_temp'];

                    if ($temp_sarma && $temp_sarma >= $temperatureLow) {

                        $should = true;

                        $day = verta()->addDay($i);
                        $txt .= "\n" . $day->formatWord('l') . $day->format(' d') . $day->formatWord(' F') . " $temperatureLow";
                    }
                }

                if ($should) NotificationMaker::make($piece->owner->user->id, 2053, $txt)->register();
            });
        }
    }

    public static function runDailyEmpiricalFrostbiteCheck(): void
    {
        foreach (Piece::query()->whereHasLevelService('daily_empirical_frostbite_forecast')->cursor() as $piece) {

            dispatch(function () use ($piece) {

                $hole = $piece->hole;

                if (!$hole) return;

                $percentSarmazadegi = EmpiricalFrostbiteCalculator::calculate($hole, date('Y-m-d'));

                if ($percentSarmazadegi->hasError()) return;

                $possibility = $percentSarmazadegi->getValue()->getPossibility();

                if ($possibility >= 10) {

                    $txt = "احتمال سرمازدگی در حوالی ایستگاه {$hole['Name']} {$possibility}٪ می باشد.";

                    if ($possibility >= 60) {
                        NotificationMaker::make($piece->owner->user->id, 2051, $txt)->register();
                    } else {
                        NotificationMaker::make($piece->owner->user->id, 2050, $txt)->register();
                    }
                }

            });
        }
    }

    public static function runDailyEmpiricalHeatstrokeCheck(): void
    {
//        foreach (Piece::query()->whereHasLevelService('daily_empirical_heatstroke_forecast')->cursor() as $piece) {
//            dispatch(function () use ($piece) {
//
//                $hole = $piece->hole;
//
//                if(!$hole) return;
//
//                return; //todo
//            });
//        }
    }

    public static function runDailyLowTempFrostbiteDamageCheck(): void
    {
        foreach (Piece::query()->whereHasLevelService('daily_low_temp_frostbite_damage_forecast')->cursor() as $piece) {

            dispatch(function () use ($piece) {

                $hole = $piece->hole;

                if (!$hole) return;

                $mintemp = HoleTempService::minDate($hole->id, date('Y-m-d'));

                $txt10 = "احتمالا افت دمای دیشب خسارت 10٪ به محصول در حوالی ایستگاه {$hole['Name']} وارد کرده باشد.";
                $txt70 = "احتمالا افت دمای دیشب خسارت 70٪ به محصول در حوالی ایستگاه {$hole['Name']} وارد کرده باشد.";


                if ($piece->level->sarmazadegi_10_temp < $mintemp) return;

                if ($piece->level->sarmazadegi_70_temp >= $mintemp) {

                    NotificationMaker::make($piece->owner->user->id, 2055, $txt70)->register();
                } else {

                    NotificationMaker::make($piece->owner->user->id, 2054, $txt10)->register();
                }
            });
        }
    }

}
