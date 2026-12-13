<?php

namespace App\Observers;

use App\Models\Owner;
use App\Models\User;

class OwnerObserver
{
    /**
     * Handle the Owner "created" event.
     *
     * @param Owner $owner
     * @return void
     */
    public function created(Owner $owner)
    {
        User::query()->updateOrCreate([
            'mobile' => $owner->Mobile1,
        ], [
            'first_name' => $owner->Name ,
            'last_name' => $owner->Lname,
            'national_code' => $owner->CodeMelli,
            'gender' => $owner->Sex,
        ]);
    }

    /**
     * Handle the Owner "updated" event.
     *
     * @param Owner $owner
     * @return void
     */
    public function updated(Owner $owner)
    {
        //
    }

    /**
     * Handle the Owner "deleted" event.
     *
     * @param Owner $owner
     * @return void
     */
    public function deleted(Owner $owner)
    {
        //
    }

    /**
     * Handle the Owner "restored" event.
     *
     * @param Owner $owner
     * @return void
     */
    public function restored(Owner $owner)
    {
        //
    }

    /**
     * Handle the Owner "force deleted" event.
     *
     * @param Owner $owner
     * @return void
     */
    public function forceDeleted(Owner $owner)
    {
        //
    }
}
