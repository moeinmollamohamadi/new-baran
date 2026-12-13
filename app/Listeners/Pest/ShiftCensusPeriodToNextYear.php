<?php

namespace App\Listeners\Pest;

use App\Events\Schedule\PestCensusEnded;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ShiftCensusPeriodToNextYear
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
     * @param PestCensusEnded $event
     * @return void
     */
    public function handle(PestCensusEnded $event)
    {
        $item = DB::table('pest_product')
            ->where('pest_id', $event->pest_id)
            ->where('product_id', $event->product_id)
            ->get([
                'census_start',
                'census_end',
            ]);

        DB::table('pest_product')
            ->where('pest_id', $event->pest_id)
            ->where('product_id', $event->product_id)
            ->update([
                'census_start' => Carbon::parse($item['census_start'])->addYear(),
                'census_end' => Carbon::parse($item['census_end'])->addYear(),
            ]);
    }
}
