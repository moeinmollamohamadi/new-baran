<?php


namespace Kavoshgaran\Exceptions\Auth;


use Throwable;

class UserIsNotActiveException extends \Exception
{
    public function __construct($message = "UserIsNotActiveException", $code = 0, Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
