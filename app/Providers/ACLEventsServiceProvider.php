<?php

namespace App\Providers;

use App\Events\GroupSaving;
use App\Events\PermissionSaving;
use App\Listeners\GroupSavingListener;
use App\Listeners\PermissionSavingListener;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class ACLEventsServiceProvider extends ServiceProvider
{
    public $listen = [
        GroupSaving::class => [
            GroupSavingListener::class,
        ],
        PermissionSaving::class => [
            PermissionSavingListener::class,
        ],
    ];

    public function boot()
    {
        parent::boot();
    }
}
