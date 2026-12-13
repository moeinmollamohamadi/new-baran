<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SateliteLogin extends Model
{
    protected $table = 'satelitelogins';
    protected $primaryKey = 'Mobile';

    protected $guarded = ['Mobile', 'HashedPassword'];
}
