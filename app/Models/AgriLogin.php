<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgriLogin extends Model
{
    public $incrementing = false;
    protected $table = 'agrilogins';
    protected $primaryKey = 'Mobile';
    protected $guarded = ['HashedPassword'];
}
