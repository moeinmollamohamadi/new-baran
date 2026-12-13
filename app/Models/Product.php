<?php

namespace App\Models;

use App\Repository\TempRepository;
use Illuminate\Database\Eloquent\Model;
use Kavoshgaran\GDD\GDD;

class Product extends Model
{
    const UPDATED_AT = null;
    const CREATED_AT = null;
    protected $guarded = ['id'];

    public function pests()
    {
        return $this->belongsToMany(Pest::class)->withPivot(['sum_gdd']);
    }

    public function pieces()
    {
        return $this->hasMany(Piece::class);
    }

    public function getFullNameAttribute()
    {
        return $this['Name'] . ' ' . $this['Type'];
    }

    public function calculateGDD(float $tmax, float $tmin)
    {
        $limit = $this['gdd_temp_limit'];
        $base = $this['gdd_temp_base'];

        if (is_null($limit) || is_null($base)) return null;

        $gdd = GDD::gdd(
            $tmax,
            $tmin,
            $limit,
            $base
        );

        return $gdd;
    }

    public function isCoolNeedSatisfied(int $hid)
    {
        return TempRepository::sumZirSefrTempInHours($hid) >= $this->collNeed;
    }
}
