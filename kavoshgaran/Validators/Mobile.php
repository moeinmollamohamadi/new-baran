<?php


namespace Kavoshgaran\Validators;


class Mobile
{
    public static function refactor($mobile): string
    {
        return preg_replace("/^(\+98|0098|98|0)?(9[0-9]{9})$/", "0$2", en_num($mobile ?? ""));
    }

    public static function validate($mobile): bool
    {
        return preg_match("/^(\+98|0098|98|0)?(9[0-9]{9})$/", en_num($mobile ?? "")) === 1;
    }
}
