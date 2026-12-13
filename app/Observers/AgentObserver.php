<?php

namespace App\Observers;

use App\Models\Agent;
use App\Models\User;

class AgentObserver
{
    /**
     * Handle the Agent "created" event.
     *
     * @param Agent $agent
     * @return void
     */
    public function created(Agent $agent)
    {
        User::query()->updateOrCreate([
            'mobile' => $agent->Mobile,
        ], [
            'first_name' => $agent->Name_Lname,
            'national_code' => $agent->MelliCode,
            'address' => $agent->Address,

        ]);
    }

    /**
     * Handle the Agent "updated" event.
     *
     * @param Agent $agent
     * @return void
     */
    public function updated(Agent $agent)
    {
        //
    }

    /**
     * Handle the Agent "deleted" event.
     *
     * @param Agent $agent
     * @return void
     */
    public function deleted(Agent $agent)
    {
        //
    }

    /**
     * Handle the Agent "restored" event.
     *
     * @param Agent $agent
     * @return void
     */
    public function restored(Agent $agent)
    {
        //
    }

    /**
     * Handle the Agent "force deleted" event.
     *
     * @param Agent $agent
     * @return void
     */
    public function forceDeleted(Agent $agent)
    {
        //
    }
}
