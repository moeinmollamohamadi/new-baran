<?php

namespace App\Models;

use App\Http\Integrations\Hesabfa\Requests\HesabfaSaveItemRequest;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kavoshgaran\Hesabfa\HesabfaApi;

/**
 * @property mixed $title
 * @property mixed $item_type
 */
class InvoiceItem extends Model
{
    use HasFactory;

    const ITEM_TYPE_PRODUCT = 0;
    const ITEM_TYPE_SERVICE = 1;
    const TYPE_SALE = 0;
    const TYPE_BUY = 1;
    const TYPE_SALE_BACK = 2;
    const TYPE_BUY_BACK = 3;
    const TYPE_WASTE = 4;
    const TYPES = [
        self::TYPE_SALE,
        self::TYPE_BUY,
        self::TYPE_SALE_BACK,
        self::TYPE_BUY_BACK,
        self::TYPE_WASTE,
    ];
    protected $guarded = ['id'];

    public static function addSystemItem(SystemInvoiceItem $item, $user_id, $quantity, $type = self::TYPE_BUY)
    {
        $unit_price = $type == 0 ? $item->sell_price : $item->buy_price;

        return self::addItem($user_id, $item->title, $item->unit, $unit_price, $quantity, $type, $item->item_type, $item->hesabfa_code, $item->discount, $item->tax);
    }

    public static function addItem($user_id, $title, $unit, $unit_price, $quantity, $type = self::TYPE_BUY, $item_type = self::ITEM_TYPE_SERVICE, $hesabfa_code = null, $discount = 0, $tax = 0.09): Model|\Illuminate\Database\Eloquent\Builder
    {
        $row = self::query()
            ->where('user_id', $user_id)
            ->where('hesabfa_code', $hesabfa_code)
            ->where('title', $title)
            ->where('unit', $unit)
            ->where('unit_price', $unit_price)
            ->where('type', $type)
            ->where('item_type', $item_type)
            ->where('discount', $discount)
            ->where('tax', $tax)
            ->whereNull('invoice_id')//not invoiced
            ->first();

        if ($row) {
            $row->increment('quantity', $quantity);

            return $row;
        }

        return self::query()
            ->create([

                'user_id' => $user_id,
                'hesabfa_code' => $hesabfa_code,
                'title' => $title,
                'type' => $type,
                'item_type' => $item_type,
                'unit' => $unit,
                'unit_price' => $unit_price,

                'quantity' => $quantity,
                'tax' => $tax,
                'discount' => $discount,
            ]);
    }

    public function getTypeTextAttribute()
    {
        if ($this['type'] == self::TYPE_BUY) return 'خرید';
        if ($this['type'] == self::TYPE_SALE) return 'فروش';
        if ($this['type'] == self::TYPE_BUY_BACK) return 'برگشت از خرید';
        if ($this['type'] == self::TYPE_SALE_BACK) return 'برگشت از فروش';
        if ($this['type'] == self::TYPE_WASTE) return 'ضایعات';

        return 'نامعلوم';
    }

    /**
     * @throws Exception
     */
    public function getHesabfaCodeAttribute($code)
    {
        $conn = new HesabfaConnector();

        if ($code) {
            $req = new HesabfaGetItemRequest($code);
            $resp = $conn->send($req);

            if($resp->successful()) return $code;
        }

        $query = [
            'SortBy' => 'Code',
            'SortDesc' => true,
            'Take' => 1,
            'Skip' => 0,
            'Filters' => [
                [
                    'Property' => 'Name',
                    'Operator' => '*',
                    'Value' => $this->title,
                ]

            ]
        ];

        $req = new HesabfaGetItemsRequest($query);
        $result = $conn->send($req)->throw()->json();

        if ($result['TotalCount'] < 1) {

            $item = [
                'Name' => $this->title,
                'ItemType' => $this->item_type,
                'Unit' => $this->unit,
                'BuyPrice' => $this->unit_price,
                'SellPrice' => $this->unit_price,
                'Active' => true,
            ];

            $req = new HesabfaSaveItemRequest($item);
            $result = $conn->send($req)->throw()->json();
            $code = $result['Code'];
        } else {

            $code = $result['List'][0]['Code'] ?? '';
        }

        $this->update(['hesabfa_code' => $code]);

        return $code;
    }
}
