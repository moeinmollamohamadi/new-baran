<?php


namespace Kavoshgaran\Validators;


class Password
{
    public static function validate($pass): bool
    {
        return preg_match("/[^A-Za-z0-9]/", $pass) === 1;
    }
}
