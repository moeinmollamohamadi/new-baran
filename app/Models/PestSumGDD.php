<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PestSumGDD extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;
    protected $table = 'pest_sum_gdd';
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
