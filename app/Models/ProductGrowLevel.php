<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductGrowLevel extends Model
{

    protected $guarded = ['id'];

    protected $casts = [
        'is_harvest' => 'bool'
    ];

    public function getServicesAttribute($value)
    {
        return json_decode($value, true);
    }

    public function setServicesAttribute($value)
    {
        $this->attributes['services'] = json_encode($value);
    }

    public function scopeWhereHasService($query, $service)
    {
        return $query->whereRaw("JSON_CONTAINS(services, '[\"$service\"]')");
    }

    public function scopeWhereProduct($query, $product)
    {
        return $query->where('product_id', is_object($product) ? $product->id : $product);
    }

    public function scopeWhereGDD($query, $gdd)
    {
        return $query->where('sum_gdd', '<=', $gdd ?? 0)->orderBy('sum_gdd', 'desc');
    }
    public function GetState()
    {
        if ($this->state==1)
            return 'مرحله اولیه';
        if ($this->state==2)
            return 'مرحله توسعه';
        if ($this->state==3)
            return 'مرحله میانی';
        if ($this->state==4)
            return 'مرحله پایانی';
        else
            return 'ثبت نشده';

    }
}
