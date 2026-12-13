<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoilType extends Model
{
    use HasFactory;

    protected $table = 'soil_types';

    public function pieces()
    {
        return $this->hasMany(Piece::class, 'soil_type_id');
    }
}
