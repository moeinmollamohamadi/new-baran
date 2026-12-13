<?php

namespace App\Listeners;

use App\Models\GrowLevelHistory;

class UpdatePieceLevelListener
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
     * @param object $event
     * @return void
     */
    public function handle($event)
    {
        GrowLevelHistory::query()
            ->create([
                'piece_id' => $event->piece->id,
                'grow_level_id' => $event->afterLevelId,
                'created_at' => now(),
            ]);
    }
}
