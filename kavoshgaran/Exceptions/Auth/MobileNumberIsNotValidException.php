<?php


namespace Kavoshgaran\Exceptions\Auth;


use Throwable;

class MobileNumberIsNotValidException extends \Exception
{
    public function __construct($message = "MobileIsNotValidException", $code = 0, Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
