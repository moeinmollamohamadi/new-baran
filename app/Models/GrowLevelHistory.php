<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrowLevelHistory extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;
    protected $table = 'grow_level_history';
    protected $guarded = ['id'];

    public function piece()
    {
        return $this->belongsTo(Piece::class);
    }

    public function level()
    {
        return $this->belongsTo(ProductGrowLevel::class, 'grow_level_id');
    }
}
