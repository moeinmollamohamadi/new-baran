<?php

namespace App\Models;

use App\Events\TechnicalForecast\TechnicalForecastAccepted;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Kavoshgaran\Session\SessionManager;

class ForecastAgriculTechnical extends Model
{
    protected $table = 'forecast_agricul_technical';

    protected $guarded = ['id'];

    protected $perDayColumn = 'created_at';

    public function getHoleName()
    {
        return $this->hole->Name;
    }

    public function hole()
    {
        return $this->belongsTo(Hole::class);
    }

    public function agricul()
    {
        return $this->belongsTo(Agricul::class);
    }

    public function accept()
    {
        if ($this->accepted_at) return;

        DB::beginTransaction();

        if ($this->shouldPay()) {

            $item = SystemInvoiceItem::query()->where('title', 'like', '%ثبت پیش بینی تخصصی%')->first();

            if (!$item) return;

            $user_id = $this->agricul->user->id;

            if (!$user_id) return;

//            InvoiceItem::addSystemItem($item, $user_id, 1, InvoiceItem::TYPE_BUY);
            InvoiceItem::addItem($user_id, 'پیش بینی تخصصی', 'عدد', 100000, 1, InvoiceItem::TYPE_BUY);
        }

        $this->update(['accepted_at' => now()]);

        DB::commit();

        event(new TechnicalForecastAccepted($this->id));
    }

    public function shouldPay()
    {
        if (!self::query()
            ->where('agricul_id', $this->agricul_id)
            ->accepted()
            ->whereDate($this->perDayColumn, $this->getAttribute($this->perDayColumn))
            ->exists())

            return true;

        return false;
    }

    public function reject()
    {
        $this->update(['rejected_at' => now()]);
    }

    public function scopeAccepted($query)
    {
        return $query->whereNotNull('accepted_at');
    }

    public function ownerAccepted()
    {
        $f = ForecastTechnicalOwnerAccept::query()
            ->where('owner_id', SessionManager::getOwnerId())
            ->where('forecast_t_id', $this->id)
            ->first();
        return $f ?? false;
    }

    public function LikeNumber()
    {
        return ForecastTechnicalOwnerAccept::query()
            ->where('forecast_t_id', $this->id)
            ->where('like', 1)
            ->count();
    }

    public function DislikeNumber()
    {
        return ForecastTechnicalOwnerAccept::query()
            ->where('forecast_t_id', $this->id)
            ->where('like', 0)
            ->count();
    }

}
