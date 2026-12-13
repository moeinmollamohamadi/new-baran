<?php


namespace Kavoshgaran\Validators;


class FloatNum
{
    public static function validate($num): bool
    {
        return preg_match('/^[-|\+]?\d+(\.\d+)?$/', en_num($num)) === 1;
    }
}
