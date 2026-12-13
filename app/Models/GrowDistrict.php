<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrowDistrict extends Model
{
    protected $table = 'growdistrict';

    protected $fillable = ['grow_id', 'ostan', 'city', 'district', 'rural_district', 'village'];
}
