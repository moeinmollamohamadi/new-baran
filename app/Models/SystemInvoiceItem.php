<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kavoshgaran\Hesabfa\HesabfaApi;

/**
 * @property mixed $sell_price
 * @property mixed $buy_price
 * @property mixed $title
 * @property mixed $unit
 * @property mixed $discount
 * @property mixed $tax
 * @property mixed $item_type
 */
class SystemInvoiceItem extends Model
{
    use HasFactory;

    protected $table = 'system_invoice_items';
    protected $guarded = ['id'];

    /**
     * @throws Exception
     */
    public function getHesabfaCodeAttribute($code)
    {
        if ($code) return $code;

        $api = new HesabfaApi();

        $result = $api->itemSave([
            'Name' => $this->title,
            'ItemType' => $this->item_type,
            'Unit' => $this->unit,
            'BuyPrice' => $this->buy_price,
            'SellPrice' => $this->sell_price,
            'Active' => true,
        ]);

        $code = $result['Code'];
        $this->update(['hesabfa_code' => $code]);

        return $code;
    }
}
