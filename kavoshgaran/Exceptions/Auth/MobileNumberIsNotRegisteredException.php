<?php


namespace Kavoshgaran\Exceptions\Auth;


use Throwable;

class MobileNumberIsNotRegisteredException extends \Exception
{
    public function __construct($message = "MobileNumberIsNotRegisteredException", $code = 0, Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

}
