<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiJson extends Model
{
    protected $table = 'api_json';
    protected $guarded = [];
    public $timestamps = false;

    public function GetColor($json)
    {

       if ($json){
           if ($json->wind_speed < 10 && $json->temp->min > 3 && $json->pop < 5) {
               return '#27a624'; //سبز
           } elseif ($json->wind_speed > 15 && $json->temp->min < 0 && $json->pop > 20) {
               return '#ec0011'; //قرمز
           } else {
               return '#f3ea00'; //زرد
           }

       }else{
           return '#009ef3'; //آبی
       }

    }

}
