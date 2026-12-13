<?php

namespace App\Exceptions;

use InvalidArgumentException;

class PermissionAlreadyExistsException extends InvalidArgumentException
{
    /**
     * Exception thrown when the permission already exists on database.
     *
     * @return PermissionAlreadyExistsException
     */
    public static function create()
    {
        $message = trans('acl.permission_already_exists');

        return new static($message);
    }
}
