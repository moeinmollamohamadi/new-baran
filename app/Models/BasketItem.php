<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BasketItem extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function addItem(string $user_mobile, string $title, int $price, int $amount = 1)
    {
        if ($price == 0 || $amount == 0) return;

        $total = $amount * $price;

        $item = BasketItem::query()
            ->where([
                ['title', $title],
                ['price', $price],
                ['user_mobile', $user_mobile],
            ])->first();

        if ($item) {

            $item->increment('amount', $amount);
            $item->increment('total', $total);
        } else {

            $item = BasketItem::query()
                ->create([
                    'user_mobile' => $user_mobile,
                    'title' => $title,
                    'price' => $price,
                    'amount' => 1,
                    'total' => $total,
                ]);
        }

        return $item;
    }

    public static function getBasketSum($mobile)
    {
        return BasketItem::query()
            ->where('user_mobile', $mobile)
            ->sum('total');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_mobile', 'mobile');
    }
}
