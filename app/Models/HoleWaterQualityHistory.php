<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HoleWaterQualityHistory extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;
    protected $table = "hole_water_quality_history";
    protected $guarded = [];
}
