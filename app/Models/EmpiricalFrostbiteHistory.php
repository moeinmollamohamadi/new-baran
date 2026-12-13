<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpiricalFrostbiteHistory extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;
    protected $table = 'empirical_frostbite_history';
    protected $guarded = ['id'];

    public function hole()
    {
        return $this->belongsTo(Hole::class);
    }

    public function piece()
    {
        return $this->belongsTo(Piece::class);
    }
}
