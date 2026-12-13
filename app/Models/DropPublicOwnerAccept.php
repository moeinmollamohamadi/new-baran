<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DropPublicOwnerAccept extends Model
{
    public $timestamps = false;
    protected $table = 'drop_public_owner_accepts';
    protected $guarded = [];
}
