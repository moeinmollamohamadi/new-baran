<?php

namespace App\Observers;

use App\CodeBase\Coordinates\UTMtoLLConverter;
use App\Models\Hole;
use App\Models\HoleWaterLevelHistory;
use App\Models\HoleWaterQualityHistory;
use MatanYadaev\EloquentSpatial\Objects\Point;

class HoleObserver
{
    public function created(Hole $hole)
    {
        $llobj = UTMtoLLConverter::convert($hole->GpsX, $hole->GpsY, $hole->Zone);

        $hole->lat = $llobj->getLat();
        $hole->lon = $llobj->getLong();
        $hole->location = new Point($llobj->getLat(), $llobj->getLong());
        $hole->saveQuietly();
    }

    public function updated(Hole $hole)
    {
        $should = false;

        foreach ($hole->getChanges() as $key => $value) {

            if (in_array($key, ['GpsX', 'GpsY', 'Zone'])) {
                $llobj = UTMtoLLConverter::convert($hole->GpsX, $hole->GpsY, $hole->Zone);

                $hole->lat = $llobj->getLat();
                $hole->lon = $llobj->getLong();

                $hole->location = new Point($llobj->getLat(), $llobj->getLong());

                $should = true;
            }

            if ($key == 'WaterLvl') {

                $hole->water_level_date_modify = date('Y-m-d');

                HoleWaterLevelHistory::query()->create([
                    'hole_id' => $hole->id,
                    'value' => $value,
                ]);

                $should = true;
            }

            if ($key == 'Quality') {

                $hole->quality_date_modify = date('Y-m-d');

                HoleWaterQualityHistory::query()->create([
                    'hole_id' => $hole->id,
                    'value' => $value,
                ]);

                $should = true;
            }
        }

        if ($should) $hole->saveQuietly();
    }

    /**
     * Handle the Hole "deleted" event.
     *
     * @param Hole $hole
     * @return void
     */
    public function deleted(Hole $hole)
    {
        //
    }

    /**
     * Handle the Hole "restored" event.
     *
     * @param Hole $hole
     * @return void
     */
    public function restored(Hole $hole)
    {
        //
    }

    /**
     * Handle the Hole "force deleted" event.
     *
     * @param Hole $hole
     * @return void
     */
    public function forceDeleted(Hole $hole)
    {
        //
    }
}
