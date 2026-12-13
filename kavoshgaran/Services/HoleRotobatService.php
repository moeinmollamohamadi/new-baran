<?php


namespace Kavoshgaran\Services;


use App\Models\HoleRotobat;

class HoleRotobatService
{
    public static function exactDateTime(int $hole_id, int $timestamp)
    {
        return HoleRotobat::query()
            ->where('hid', $hole_id)
            ->whereDate('Date', date('Y-m-d', $timestamp))
            ->whereTime('Time', '<=', date('H:i:s', $timestamp +60))
            ->whereTime('Time', '>=', date('H:i:s', $timestamp -60))
            ->orderByDesc('Time')
            ->value('rotobat');
    }

    public static function inexactDateTime(int $hole_id, int $timestamp, int $accuracy = 2 * 60 )
    {
        return HoleRotobat::query()
            ->where('hid', $hole_id)
            ->whereDate('Date', date('Y-m-d', $timestamp))
            ->whereTime('Time', '<=', date('H:i:s', $timestamp + $accuracy))
            ->whereTime('Time', '>=', date('H:i:s', $timestamp - $accuracy))
            ->orderByDesc('Time')
            ->value('rotobat');
    }
}
