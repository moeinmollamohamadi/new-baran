<?php


namespace Kavoshgaran\Sun;


class Sun
{
    /**
     * @param string $date
     * @param float $latitude
     * @param float $longitude
     * @return string
     */
    public static function getSunnyHoursLengthInTimeStringFormat(string $date, float $latitude, float $longitude): string
    {
        $N = self::getSunnyHoursLengthInSeconds($date, $latitude, $longitude);

        $hours = intval($N / 3600);
        $minutes = intval(($N % 3600) / 60);

        return "$hours:$minutes";
    }

    /**
     * @param string $date
     * @param float $latitude
     * @param float $longitude
     * @return int
     */
    public static function getSunnyHoursLengthInSeconds(string $date, float $latitude, float $longitude): int
    {
        return self::getSunsetTimeStamp($date, $latitude, $longitude) - self::getSunriseTimeStamp($date, $latitude, $longitude);
    }

    /**
     * @param string $date
     * @param float $latitude
     * @param float $longitude
     * @return false|float|int|string
     */
    public static function getSunsetTimeStamp(string $date, float $latitude, float $longitude)
    {
        return date_sunset(strtotime($date), SUNFUNCS_RET_TIMESTAMP, $latitude, $longitude);
    }

    /**
     * @param string $date
     * @param float $latitude
     * @param float $longitude
     * @return false|float|int|string
     */
    public static function getSunriseTimeStamp(string $date, float $latitude, float $longitude)
    {
        return date_sunrise(strtotime($date), SUNFUNCS_RET_TIMESTAMP, $latitude, $longitude);
    }
}
