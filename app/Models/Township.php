<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Township extends Model
{
    use HasFactory;

    public function getFullNameAttribute()
    {
        return "{$this->country}, {$this->state}, {$this->name}";
    }

    public function getStandardNameAttribute()
    {
        return "{$this->state}, {$this->name}";
    }

    public function holes()
    {
        return $this->hasMany(Hole::class);
    }
}
