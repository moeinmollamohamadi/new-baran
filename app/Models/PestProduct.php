<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PestProduct extends Model
{
    use HasFactory;

    protected $table = 'pest_product';

    public function pest()
    {
        return $this->belongsTo(Pest::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getNamePest()
    {
        return Pest::query()->find($this->pest_id)->name ?? 'یافت نشد!';
    }

    public function getNamePiece()
    {
        return Pest::query()->find($this->product_id)->name ?? 'یافت نشد!';
    }

}
