<?php

namespace App\Observers;

use App\Models\Agricul;
use App\Models\User;

class AgriculObserver
{
    /**
     * Handle the Agricul "created" event.
     *
     * @param Agricul $agricul
     * @return void
     */
    public function created(Agricul $agricul)
    {
        User::query()->updateOrCreate([
            'mobile' => $agricul->Mobile,
        ], [
            'first_name' => $agricul->Name ,
            'last_name' => $agricul->Lname,
            'national_code' => $agricul->national_code,
            'gender' => $agricul->Sex,
            'address' => $agricul->Address,
            'township_id' => $agricul->township_id,
        ]);
    }

    /**
     * Handle the Agricul "updated" event.
     *
     * @param Agricul $agricul
     * @return void
     */
    public function updated(Agricul $agricul)
    {
        //
    }

    /**
     * Handle the Agricul "deleted" event.
     *
     * @param Agricul $agricul
     * @return void
     */
    public function deleted(Agricul $agricul)
    {
        //
    }

    /**
     * Handle the Agricul "restored" event.
     *
     * @param Agricul $agricul
     * @return void
     */
    public function restored(Agricul $agricul)
    {
        //
    }

    /**
     * Handle the Agricul "force deleted" event.
     *
     * @param Agricul $agricul
     * @return void
     */
    public function forceDeleted(Agricul $agricul)
    {
        //
    }
}
