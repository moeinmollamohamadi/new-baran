<?php

namespace App\Observers;

use App\Models\Piece;

class PieceObserver
{
    /**
     * Handle the Piece "created" event.
     *
     * @param Piece $piece
     * @return void
     */
    public function created(Piece $piece)
    {
        //
    }

    /**
     * Handle the Piece "updated" event.
     *
     * @param Piece $piece
     * @return void
     */
    public function updated(Piece $piece)
    {
        $should = false;

        foreach ($piece->getChanges() as $key => $value) {

            if ($key == 'last_level_id') {

                $level = $piece->level;

                if ($level) {
                    $piece->level_services = $level['services'];
                    $should = true;
                }
            }
        }

        if ($should) $piece->saveQuietly();
    }

    /**
     * Handle the Piece "deleted" event.
     *
     * @param Piece $piece
     * @return void
     */
    public function deleted(Piece $piece)
    {
        //
    }

    /**
     * Handle the Piece "restored" event.
     *
     * @param Piece $piece
     * @return void
     */
    public function restored(Piece $piece)
    {
        //
    }

    /**
     * Handle the Piece "force deleted" event.
     *
     * @param Piece $piece
     * @return void
     */
    public function forceDeleted(Piece $piece)
    {
        //
    }
}
