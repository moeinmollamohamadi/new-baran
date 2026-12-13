<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductGDDHistory extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;
    protected $table = 'product_gdd_history';
    protected $guarded = ['id'];

    public function hole()
    {
        return $this->belongsTo(Hole::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
