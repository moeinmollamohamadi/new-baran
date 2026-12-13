<?php

namespace App\Observers;

use App\Models\Admin;
use App\Models\User;

class AdminObserver
{
    /**
     * Handle the Admin "created" event.
     *
     * @param Admin $admin
     * @return void
     */
    public function created(Admin $admin)
    {
        User::query()->updateOrCreate([
            'mobile' => $admin->Mobile,
        ], [
            'first_name' => $admin->Name ,
            'last_name' => $admin->Lname,
            'national_code' => $admin->national_code,
            'gender' => $admin->Sex,
            'address' => $admin->address,
            'township_id' => $admin->township_id,
        ]);
    }

    /**
     * Handle the Admin "updated" event.
     *
     * @param Admin $admin
     * @return void
     */
    public function updated(Admin $admin)
    {
        // dd($admin);
    }

    /**
     * Handle the Admin "deleted" event.
     *
     * @param Admin $admin
     * @return void
     */
    public function deleted(Admin $admin)
    {
        //
    }

    /**
     * Handle the Admin "restored" event.
     *
     * @param Admin $admin
     * @return void
     */
    public function restored(Admin $admin)
    {
        //
    }

    /**
     * Handle the Admin "force deleted" event.
     *
     * @param Admin $admin
     * @return void
     */
    public function forceDeleted(Admin $admin)
    {
        //
    }
}
