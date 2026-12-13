<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PestReport extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;
    public const CREATED_AT = null;

    protected $table = 'pest_reports';
    protected $guarded = ['id'];
    protected $casts = [
        'object_details' => 'array',
        'occurs_date' => 'date',
    ];

    public function pest()
    {
        return $this->belongsTo(Pest::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeWhereInRange($query, $lat, $lng)
    {
        return $query->whereRaw("ST_Distance_Sphere( point({$this->table}.latitude, {$this->table}.longitude), point($lat, $lng) ) <= {$this->table}.effective_radius");
    }

    public function scopeWhereInDistance($query, $lat, $lng, $distance)
    {
        return $query->whereRaw("ST_Distance_Sphere( point({$this->table}.latitude, {$this->table}.longitude), point($lat, $lng) ) <= {$distance}");
    }
    public function GetLikeCount($date,$product_id,$pest_id,$piece)
    {

       $count_like=\App\Models\PestReport::query()
            ->where('product_id', $product_id)
            ->where('pest_id', $pest_id)
            ->whereBetween('occurs_date', [$date->copy()->subDays(5)->toDateString(), $date->copy()->toDateString()])
            ->whereInDistance($piece->location->latitude, $piece->location->longitude, 5_000)
            ->count();


        return $count_like;

    }
}
