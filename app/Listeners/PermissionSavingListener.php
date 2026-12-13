<?php

namespace App\Listeners;

use App\Events\PermissionSaving;
use App\Exceptions\PermissionAlreadyExistsException;

class PermissionSavingListener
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
     * @param PermissionSaving $event
     *
     * @return void
     */
    public function handle(PermissionSaving $event)
    {
        $permission = $event->permission;
        $permissionModel = app(config('acl.models.permission'));
        $permissionAlreadyExists = $permissionModel
            ->where('slug', $permission->slug)
            ->orWhere('name', $permission->name)
            ->first();
        if (!is_null($permissionAlreadyExists)) {
            throw PermissionAlreadyExistsException::create();
        }
    }
}
