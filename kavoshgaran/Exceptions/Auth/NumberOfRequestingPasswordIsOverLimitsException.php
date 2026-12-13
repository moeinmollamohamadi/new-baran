<?php


namespace Kavoshgaran\Exceptions\Auth;


use Throwable;

class NumberOfRequestingPasswordIsOverLimitsException extends \Exception
{
    public function __construct($message = "NumberOfRequestingPasswordIsOverLimitsException", $code = 0, Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
