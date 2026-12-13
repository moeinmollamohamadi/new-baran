<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    public const UPDATED_AT = null;
    public const CREATED_AT = null;
    protected $guarded = ['id'];

    public function getFullName()
    {
        return "{$this->state}، {$this->Name}";
    }

    public function getOstan()
    {
        return Ostan::query()->find($this->Ostan);
    }
}
