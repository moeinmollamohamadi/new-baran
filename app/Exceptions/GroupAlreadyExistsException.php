<?php

namespace App\Exceptions;

use InvalidArgumentException;

class GroupAlreadyExistsException extends InvalidArgumentException
{
    /**
     * Thrown when the group with the given slug already exists.
     */
    public static function create()
    {
        $message = trans('acl.group_already_exists');

        throw new static($message);
    }
}
