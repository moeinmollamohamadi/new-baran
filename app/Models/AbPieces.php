<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbPieces extends Model
{
    protected $guarded = [];
    protected $table = 'ab_pieces';
    public $timestamps = false;

    public function piece()
    {

        return $this->belongsTo(Piece::class);
    }

    public function ab()
    {
        return $this->belongsTo(ab_histoty::class, 'id', 'ab_id');
    }

    public function getOwnerName()
    {

        $previous = ab_histoty::query()->where('id', $this->ab_id)->first();
        if ($previous) {
            $owner = Owner::query()->find($previous->oid);
            if ($owner)
                return $owner->Name . ' ' . $owner->Lname;
        }
        return 'ثبت نشده ';
    }
    function decimalToHoursMinutes() {


        //$minutes=$decimalHours*60;
        //$hours = floor($minutes / 60);
        //$remainingMinutes = $minutes % 60;

        if ($this->sumHour < 0) {
            return ['hours' => 0, 'minutes' => 0];
        }

        $hours = floor($this->sumHour);
        $minutes = floor(($this->sumHour - $hours) * 60);

        $minutesDecimal = $minutes / 60;
        $time = $hours.':'. $minutes.':'.round($minutesDecimal,0);

        return $time;

    }

}
