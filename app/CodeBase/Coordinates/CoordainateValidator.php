<?php


namespace App\CodeBase\Coordinates;


class CoordainateValidator
{
    public static function validateLatLong($lat, $long): bool
    {
        return self::validateLat($lat) && self::validateLong($long);
    }

    public static function validateLat($lat): bool
    {
        return preg_match('/^[-]?(([0-8]?[0-9])\.(\d+))|(90(\.0+)?)$/', $lat);
    }

    public static function validateLong($long): bool
    {
        return preg_match('/^[-]?((((1[0-7][0-9])|([0-9]?[0-9]))\.(\d+))|180(\.0+)?)$/', $long);
    }

    public static function validateUTM($x, $y, $zone): bool
    {
        sscanf($zone, "%d%s", $zoneNumber, $zoneLetter);
        return self::validateUTMX($x) && self::validateUTMY($y) && self::validateUTMZoneNumber($zoneNumber);
    }

    public static function validateUTMX($x): bool
    {
        return $x > 99999 && $x < 1000000; // $x should be 6 digit
    }

    public static function validateUTMY($y): bool
    {
        return $y > 999999 && $y < 10000000; // $y should be 7 digit
    }

    public static function validateUTMZoneNumber($num): bool
    {
        return $num > 0 && $num < 61; // $num should be in range 1 to 60
    }
}
