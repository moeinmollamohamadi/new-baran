<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoleTemp extends Model
{
    protected $table = "holetemps";

    protected $guarded = ['updated_at', 'created_at'];

    public static function getTodayHoleLastTemp($hole_id)
    {

        return self::getDateHoleLastTemp($hole_id, date('Y-m-d'));
    }

    public static function getDateHoleLastTemp($hole_id, $date)
    {

        return HoleTemp::query()->where('Date', $date)->where('hid', $hole_id)->latest()->first()->temp ?? 0;
    }

    public static function getTodayHoleMaxTemp($hole_id)
    {

        return self::getDateHoleMaxTemp($hole_id, date('Y-m-d'));
    }

    public static function getDateHoleMaxTemp($hole_id, $date)
    {

        return HoleTemp::query()->where('Date', $date)->where('hid', $hole_id)->max('temp') ?? 0;
    }

    public static function getTodayHoleMinTemp($hole_id)
    {

        return self::getDateHoleMinTemp($hole_id, date('Y-m-d'));
    }

    public static function getDateHoleMinTemp($hole_id, $date)
    {

        return HoleTemp::query()->where('Date', $date)->where('hid', $hole_id)->min('temp') ?? 0;
    }

    public static function getTodayHoleAvgTemp($hole_id)
    {

        return self::getDateHoleAvgTemp($hole_id, date('Y-m-d'));
    }

    public static function getDateHoleAvgTemp($hole_id, $date)
    {

        return HoleTemp::query()->where('Date', $date)->where('hid', $hole_id)->avg('temp') ?? 0;
    }

    public function hole()
    {
        return $this->belongsTo(Hole::class, 'hid');
    }

    public function scopeWhereHole($query, $hole_id)
    {
        return $query->where('hid', $hole_id);
    }

}
