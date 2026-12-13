<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskScheduleSystemProduct extends Model
{
    public $timestamps = false;
    protected $table = 'task_schedule_system_product';
    protected $guarded = [];
    public function GetNameProduct()
    {
        $product=Product::query()->find($this->product_id);
        if (isset($product))
            return $product->Name.'،'.$product->Type;
        else
            return 'محصول نا مشخص';
    }
}
