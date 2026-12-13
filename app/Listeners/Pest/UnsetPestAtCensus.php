<?php

namespace App\Listeners\Pest;

use App\Events\Schedule\PestCensusEnded;
use Illuminate\Support\Facades\DB;

class UnsetPestAtCensus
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
        DB::table('pest_product')
            ->where('pest_id', $event->pest_id)
            ->where('product_id', $event->product_id)
            ->update(['at_census', 0]);
    }
}
