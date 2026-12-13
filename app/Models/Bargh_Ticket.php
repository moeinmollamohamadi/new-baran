<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bargh_Ticket extends Model
{
    public $timestamps = false;
    protected $table = 'bargh_ticket';
    protected $guarded = ['id'];
    
}
