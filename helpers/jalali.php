<?php

use Hekmatinasser\Verta\Verta;

if (!function_exists('jYear')) {

    function jYear(): int
    {

        return \verta()->year;
    }
}

if (!function_exists('jMonth')) {

    function jMonth(): int
    {

        return \verta()->month;
    }
}

if (!function_exists('isNimeAvvalSaleJalali')) {

    function isNimeAvvalSaleJalali(): bool
    {

        return \verta()->month <= 6 && \verta()->month >= 1;
    }
}

if (!function_exists('isBetween15FarvardinAnd8Aban')) {

    function isBetween15FarvardinAnd8Aban(): bool
    {
        if (\verta()->month > 8)
            return 0;
        elseif (\verta()->month == 8 && \verta()->day >= 8)
            return 0;
        elseif (\verta()->month == 1 && \verta()->day <= 15)
            return 0;
        else
            return 1;
    }
}

if (!function_exists('mehrEmsalDateTime')) {

    function mehrEmsalDateTime(): DateTime
    {

        return Verta::createJalaliDate(null, 7, 1)->datetime();
    }
}

if (!function_exists('mehrParsalDateTime')) {

    function mehrParsalDateTime(): DateTime
    {

        return Verta::createJalaliDate(jYear() - 1, 7, 1)->datetime();
    }
}

if (!function_exists('farvardinParsalDateTime')) {

    function farvardinParsalDateTime(): DateTime
    {

        return Verta::createJalaliDate(jYear() - 1, 1, 1)->datetime();
    }
}


if (!function_exists('farvardinEmsalDateTime')) {

    function farvardinEmsalDateTime(): DateTime
    {

        return Verta::createJalaliDate(null, 1, 1)->datetime();
    }
}

if (!function_exists('mehrSaleBaadlDateTime')) {

    function mehrSaleBaadlDateTime(): DateTime
    {

        return Verta::createJalaliDate(jYear() + 1, 7, 1)->datetime();
    }
}

if (!function_exists('farvardinSaleBaadlDateTime')) {

    function farvardinSaleBaadlDateTime(): DateTime
    {

        return Verta::createJalaliDate(jYear() + 1, 1, 1)->datetime();
    }
}

if (!function_exists('farmersWeek')) {

    function farmersWeek(): int
    {
        return isNimeAvvalSaleJalali() ? round(verta()->diff(mehrParsalDateTime())->days / 7) : round(verta()->diff(mehrEmsalDateTime())->days / 7);
    }
}
