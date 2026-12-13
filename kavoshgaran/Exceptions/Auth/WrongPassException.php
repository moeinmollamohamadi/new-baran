<?php


namespace Kavoshgaran\Exceptions\Auth;


use Throwable;

class WrongPassException extends \Exception
{
    public function __construct($message = "WrongPassException", $code = 0, Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
