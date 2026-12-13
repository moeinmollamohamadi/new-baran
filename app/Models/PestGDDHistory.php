<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PestGDDHistory extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;
    protected $table = 'pest_gdd_history';
    protected $guarded = ['id'];

    public function hole()
    {
        return $this->belongsTo(Hole::class);
    }

    public function pest()
    {
        return $this->belongsTo(Pest::class);
    }
}
