<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgricalPayment extends Model
{
    protected $table = 'agricul_payments';
    protected $guarded = [];

    public function agricul()
    {

        return $this->belongsTo(Agricul::class);
    }
}
