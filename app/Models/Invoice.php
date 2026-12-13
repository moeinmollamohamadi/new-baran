<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Kavoshgaran\Hesabfa\HesabfaApi;

/**
 * @property mixed $hesabfa_number
 * @property mixed $type
 */
class Invoice extends Model
{
//    use HasFactory;

    const STATUS_DRAFT = 0;
    const STATUS_WAITING_TO_CONFIRM = 1;
    const STATUS_CONFIRMED = 2;
    const STATUS_PAYED = 3;
    const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_WAITING_TO_CONFIRM,
        self::STATUS_CONFIRMED,
        self::STATUS_PAYED,
    ];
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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTotalAttribute()
    {
        $sum = 0;
        $sum += InvoiceItem::query()->selectRaw('sum(`unit_price` * `quantity` * (1+`tax`-`discount`)) as sum')->where('invoice_id', $this['id'])->where('type', InvoiceItem::TYPE_BUY)->value('sum');
        $sum -= InvoiceItem::query()->selectRaw('sum(`unit_price` * `quantity` * (1+`tax`-`discount`)) as sum')->where('invoice_id', $this['id'])->where('type', InvoiceItem::TYPE_SALE)->value('sum');

        return $sum;
    }

    public function getDiscountAttribute()
    {
        $sum = 0;
        $sum += InvoiceItem::query()->selectRaw('sum(`unit_price` * `quantity` * (`discount`)) as sum')->where('invoice_id', $this['id'])->where('type', InvoiceItem::TYPE_BUY)->value('sum');
        $sum -= InvoiceItem::query()->selectRaw('sum(`unit_price` * `quantity` * (`discount`)) as sum')->where('invoice_id', $this['id'])->where('type', InvoiceItem::TYPE_SALE)->value('sum');

        return $sum;
    }

    public function getTaxAttribute()
    {
        $sum = 0;
        $sum += InvoiceItem::query()->selectRaw('sum(`unit_price` * `quantity` * (`tax`)) as sum')->where('invoice_id', $this['id'])->where('type', InvoiceItem::TYPE_BUY)->value('sum');
        $sum -= InvoiceItem::query()->selectRaw('sum(`unit_price` * `quantity` * (`tax`)) as sum')->where('invoice_id', $this['id'])->where('type', InvoiceItem::TYPE_SALE)->value('sum');

        return $sum;
    }

    public function getStatusTextAttribute()
    {
        return self::getStatusText($this['status']);
    }

    public static function getStatusText($status)
    {
        if ($status == self::STATUS_CONFIRMED) return 'تایید شده';
        if ($status == self::STATUS_DRAFT) return 'پیش نویس';
        if ($status == self::STATUS_PAYED) return 'پرداخت شده';
        if ($status == self::STATUS_WAITING_TO_CONFIRM) return 'منتظر تایید';

        return 'نامعلوم';
    }

    /**
     * @throws Exception
     */
    public function syncWithHesabfa()
    {

        $result = (new HesabfaApi())->invoiceGet($this->hesabfa_number, $this->type);

        $this->update([
            'sum' => $result['Sum'],
            'payable' => $result['Payable'],
            'paid' => $result['Paid'],
            'rest' => $result['Rest'],
            'note' => $result['Note'],
            'status' => $result['Status'],
        ]);
    }
}
