<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ab_histoty extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $table = 'ab_history';

    public function hasDivisionedPieces()
    {
        return (AbPieces::query()->where('ab_id', $this->id)->count() > 0);
    }

    public function abPieces()
    {
        return $this->hasMany(AbPieces::class, 'ab_id', 'id');
    }

    public function abPiece($id)
    {

        return AbPieces::query()->where('ab_id', $this->id)->where('piece_id', $id)->first();
    }

    public function abFindPiecesAbHour($id)
    {

        $abPiece = AbPieces::query()->where('ab_id', $this->id)->where('piece_id', $id)->first();
        if ($abPiece)
            return $abPiece->sumHour;
        else
            return 0;
    }

    public function getDate()
    {

//        $date = explode(' ', $this->Created_at)[0];
//        $array = explode('-', $date);
//
//        $iranianData = gregorian_to_jalali($array[0], $array[1], $array[2]);
//        return $iranianData[0] . '/' . $iranianData[1] . '/' . $iranianData[2];
        return verta($this->Created_at)->format('Y/m/d');
    }

    public function getTime()
    {

        $time = explode(' ', $this->Created_at)[1];
        $time = explode(':', $time);
        return $time[0] . ':' . $time[1];
    }

    public function getBeforAbOwnerName()
    {

        $previous = ab_histoty::query()->where('id', '<', $this->id)->orderBy('id', 'desc')->first();
        if ($previous) {
            $owner = Owner::query()->find($previous->oid);
            if ($owner)
                return $owner->Name . ' ' . $owner->Lname;
        }
        return 'قبل از شما آبی ثبت نشده ';
    }

}
