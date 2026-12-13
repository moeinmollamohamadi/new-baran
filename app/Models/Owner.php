<?php

namespace App\Models;

use Carbon\Carbon;
use DateTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Owner extends Model
{

    protected $guarded = ['id'];

    protected $casts = [

        'IsActive' => 'bool',
    ];

    //protected $fillable = ['DateAbBadi', 'HourSum'];
    public function getFullNameAttribute()
    {
        return $this['Name'] . ' ' . $this['Lname'];
    }

    public function getActivationStatusText()
    {
        return $this->IsActive ? 'فعال' : 'غیرفعال';
    }

    public function getActivationToggleStatusText()
    {
        return !$this->IsActive ? 'فعال' : 'غیرفعال';
    }

    public function toggleActivation()
    {
        $this->update(['IsActive' => !$this->IsActive]);
    }

    public function lastLogin()
    {
        return $this->user->last_login_at ?? null;
    }

    public function lastActivity()
    {
        return Carbon::createFromTimestamp(DB::table('sessions')->where('user_id', $this->user->id)->orderBy('last_activity', 'desc')->value('last_activity')) ?? new DateTime('-100 year');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'Mobile1', 'mobile');
    }

    public function lastLoginWorker()
    {
        return $this->worker->last_login_at ?? new DateTime('-100 year');
    }

    public function lastActivityWorker()
    {
        return Carbon::createFromTimestamp(DB::table('sessions')->where('user_id', $this->worker->id)->orderBy('last_activity', 'desc')->value('last_activity')) ?? new DateTime('-100 year');
    }

    public function worker()
    {
        return $this->belongsTo(User::class, 'Mobile2', 'mobile');
    }

    public function hole()
    {
        return $this->belongsTo(Hole::class, 'hid');
    }

    public function pieces()
    {
        return $this->hasMany(Piece::class, 'owner_id');
    }

    public function getHoleIds(): array
    {
        return Piece::query()->where('owner_id', $this->id)->pluck('hole_id')->toArray();
    }


//    public static function hasTimeOverlap($dateAbBadi, $hourSum,$hole_id, $ignoreId = null)
//    {
//        $endTime = (new \DateTime($dateAbBadi))->modify("+{$hourSum} hours");
//
//        $query = self::where('hid',$hole_id)->where(function ($query) use ($dateAbBadi, $endTime) {
//            $query->whereBetween('DateAbBadi', [$dateAbBadi, $endTime])
//                ->orWhereRaw('? BETWEEN DateAbBadi AND DATE_ADD(DateAbBadi, INTERVAL HourSum HOUR)', [$dateAbBadi]);
//        });
//
//        if ($ignoreId) {
//            $query->where('id', '!=', $ignoreId);
//        }
//
//        return $query->first()??null;
//    }
    public static function hasTimeOverlap($dateAbBadi, $hourSum, $hole_id, $ignoreId = null)
    {
        // محاسبه زمان شروع و پایان برای زمان جدید
        $newStart = new \DateTime($dateAbBadi);
        $newEnd = (new \DateTime($dateAbBadi))->modify("+{$hourSum} hours");
//        $newStart = Carbon::parse($dateAbBadi);
//        $newEnd = $newStart->copy()->addHours($hourSum);

        // ساختن پرس و جو
        $query = self::where('hid', $hole_id)
            ->where(function ($query) use ($newStart, $newEnd) {
                // بررسی تداخل با رکوردهای موجود
                $query->where(function ($query) use ($newStart, $newEnd) {
                    // زمان جدید با شروع زمان موجود تداخل دارد
                    $query->whereDate('DateAbBadi', '<', $newEnd)
                        // زمان جدید با پایان زمان موجود تداخل دارد
                        ->whereRaw('DATE_ADD(DateAbBadi, INTERVAL HourSum HOUR) > ?', [$newStart]);
                });
            });




        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->first()??null;
    }

}
