<?php


namespace Kavoshgaran\Services;


use App\Models\HoleTemp;

class HoleTempService
{
    public static function exactDateTime(int $hole_id, int $timestamp)
    {
        return HoleTemp::query()
            ->where('hid', $hole_id)
            ->whereDate('Date', date('Y-m-d', $timestamp))
            ->whereTime('Time', '<=', date('H:i:s', $timestamp + 60))
            ->whereTime('Time', '>=', date('H:i:s', $timestamp -60))
            ->orderByDesc('Time')
            ->value('temp');
    }

    public static function inexactDateTime(int $hole_id, int $timestamp, int $accuracy = 2 * 60 )
    {
        return HoleTemp::query()
            ->where('hid', $hole_id)
            ->whereDate('Date', date('Y-m-d', $timestamp))
            ->whereTime('Time', '<=', date('H:i:s', $timestamp + $accuracy))
            ->whereTime('Time', '>=', date('H:i:s', $timestamp - $accuracy ))
            ->orderByDesc('Time')
            ->value('temp');
    }

    public static function maxDate(int $hole_id, string $date)
    {
        return HoleTemp::query()
            ->where('hid', $hole_id)
            ->whereDate('Date', $date)
            ->max('temp');
    }

    public static function minDate(int $hole_id, string $date)
    {
        return HoleTemp::query()
            ->where('hid', $hole_id)
            ->whereDate('Date', $date)
            ->min('temp');
    }
}
