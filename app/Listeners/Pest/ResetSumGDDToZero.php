<?php

namespace App\Listeners\Pest;

use App\Events\Schedule\PestCensusEnded;
use App\Models\PestSumGDD;

class ResetSumGDDToZero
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
        PestSumGDD::query()
            ->where('pest_id', $event->pest_id)
            ->where('product_id', $event->product_id)
            ->update(['sum_gdd', 0]);
    }
}
