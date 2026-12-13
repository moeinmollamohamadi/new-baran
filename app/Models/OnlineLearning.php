<?php

namespace App\Models;

use App\Events\OnlineLearning\OnlineLearningAccepted;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use function auth;

class OnlineLearning extends Model
{
    protected $table = "online_learning";

    protected $perDayColumn = 'created_at';

    protected $guarded = ['id'];

    protected $casts = [

        'content' => 'array',
    ];

    public function agricul()
    {
        return $this->belongsTo(Agricul::class, 'agricul_id', 'id');
    }

    public function reject()
    {
        $this->update(['rejected_at' => now()]);
    }

    public function accept()
    {
        if ($this->accepted_at) return;

        DB::beginTransaction();

        if ($this->shouldPay()) {

            $item = SystemInvoiceItem::query()->where('title', 'like', '%ثبت آموزش%')->first();

            if (!$item) return;

            $user_id = $this->agricul->user->id;

            if (!$user_id) return;

//            InvoiceItem::addSystemItem($item, $user_id, 1, InvoiceItem::TYPE_BUY);
            InvoiceItem::addItem($user_id, 'آموزش', 'عدد', 100000, 1, InvoiceItem::TYPE_BUY);
        }

        $this->update(['accepted_at' => now()]);

        DB::commit();

        event(new OnlineLearningAccepted($this->id));
    }

    public function shouldPay()
    {
        return self::query()
                ->where('agricul_id', $this->agricul_id)
                ->accepted()
                ->whereDate($this->perDayColumn, $this->getAttribute($this->perDayColumn))
                ->exists() == false;
    }

    public function scopeAccepted($query)
    {
        return $query->whereNotNull('accepted_at');
    }

    public function likeAgent()
    {
        return LikeOnlineLearning::query()->where('agent_id', auth()->user()->agent->id)->where('ol_id', $this->id)->exists();
    }

}
