<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwnerLogin extends Model
{
    public $incrementing = false;
    protected $table = 'ownerlogins';
    protected $primaryKey = 'Mobile';
    protected $guarded = ['HashedPassword'];
}
