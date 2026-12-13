<?php

namespace App\Listeners\WaterTurn;

use App\Events\Device\PumpTurnedOn;
use App\Models\Hole;
use App\Models\HoleStatus;
use App\Models\Owner;
use Carbon\Carbon;

class ShiftWaterTurnAfterRepairTurnedOff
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
     * @param PumpTurnedOn $event
     * @return void
     */
    public function handle(PumpTurnedOn $event)
    {
        $hole = Hole::query()->where('Dev_Id', $event->device_id)->first();

        if (!$hole) return;
        if ($hole->Status != 1) return;

        $timestamp = Carbon::parse($event->timestamp);

        // 1.mohasebe zaman khamoshi
        $offlast = HoleStatus::query()->where('Status', 'OFF')->where('hid', $hole->id)->orderBy('id', 'desc')->take(2)->get();
        $ON_last = HoleStatus::query()->where('Status', 'ON')->where('hid', $hole->id)->orderBy('id', 'desc')->take(2)->get();
        $latest_date_off = Carbon::parse($offlast[0]['created_at']);///akhari OFF
        $latest_date_ON = Carbon::parse($ON_last[0]['created_at']);///akhari ON GHABL AZ IN

        $mizan_khamoshi = $timestamp->diffInMinutes($latest_date_off);

        // ekhtelaf on off ghabli
        $ekhtelaf_two_ghabli = $latest_date_ON->diffInMinutes($latest_date_off);

        // ab_now=1
        $owner_in_ab = Owner::query()->where('hid', $hole->id)->where('AbNow', 1)->first();

        if ($owner_in_ab) {

            $kol_ab_date = Carbon::parse($owner_in_ab->DateAbBadi)->addHours($owner_in_ab->HourSum);
            $mandeh_date_Ab_in_min = $kol_ab_date->diffInMinutes($latest_date_off);///in min


            $zarar_bood = 0;

            if ($ekhtelaf_two_ghabli >= 30) {

                $zarar_bood = $owner_in_ab->ZararOff;
            }

            $date_ab_badi_for_abnow = Carbon::parse($owner_in_ab->DateAbBadi);

            // tah ab khodesh zarrabood va khamoshi
            $remain_date = $date_ab_badi_for_abnow->addMinutes($mandeh_date_Ab_in_min)->addMinutes($zarar_bood)->addMinutes($mizan_khamoshi);

            $owner_in_ab->RemainAb = $remain_date;
            $owner_in_ab->save();
        }

        // ab_now=0;
        $owners_not_in_ab = Owner::query()->where('hid', $hole->id)->where('AbNow', 0);

        foreach ($owners_not_in_ab as $owner_not_in_ab) {

            $dtb = Carbon::parse($owner_not_in_ab->DateAbBadi);

            $newdtb = $dtb->addMinutes($zarar_bood)->addMinutes($mizan_khamoshi);
            $owner_not_in_ab->DateAbBadi = $newdtb;
        }
    }
}
