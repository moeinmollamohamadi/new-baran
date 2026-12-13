<?php

namespace App\Listeners\Pest;

use App\Events\Schedule\PestCensusStarted;
use Illuminate\Support\Facades\DB;

class SetPestAtCensus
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
     * @param PestCensusStarted $event
     * @return void
     */
    public function handle(PestCensusStarted $event)
    {
        DB::table('pest_product')
            ->where('pest_id', $event->pest_id)
            ->where('product_id', $event->product_id)
            ->update(['at_census', 1]);
    }
}
