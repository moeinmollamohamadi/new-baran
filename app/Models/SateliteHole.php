<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SateliteHole extends Model
{
    protected $table = 'sateliteholes';
    protected $primaryKey = 'satelite_id';

    protected $fillable = ['satelite_id', 'hole_id'];
}
