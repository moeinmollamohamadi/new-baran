<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoleWindDirection extends Model
{

    public $timestamps = false;
    protected $table = 'hole_wind_direction';
    protected $guarded = ['id'];


    public function hole()
    {
        return $this->belongsTo(Hole::class, 'hole_id');
    }
    public static function degreeToDirection($degree)
    {

        // نرمال‌سازی درجه به بازه 0 تا 360
        $degree = fmod(($degree + 360), 360);

        if($degree >= 337.5 || $degree < 22.5) {
            return 'شمال';
        } elseif($degree >= 22.5 && $degree < 67.5) {
            return 'شمال شرقی';
        } elseif($degree >= 67.5 && $degree < 112.5) {
            return 'شرق';
        } elseif($degree >= 112.5 && $degree < 157.5) {
            return 'جنوب شرقی';
        } elseif($degree >= 157.5 && $degree < 202.5) {
            return 'جنوب';
        } elseif($degree >= 202.5 && $degree < 247.5) {
            return 'جنوب غربی';
        } elseif($degree >= 247.5 && $degree < 292.5) {
            return 'غرب';
        } elseif($degree >= 292.5 && $degree < 337.5) {
            return 'شمال غربی';
        } else {
            return 'نامشخص';
        }
    }

}
