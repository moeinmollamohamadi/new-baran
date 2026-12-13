<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Notification extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    const TYPE_SUCCESS = 'success';
    const TYPE_INFO = 'info';
    const TYPE_WARNING = 'warning';
    const TYPE_DANGER = 'danger';

    protected $guarded = ['id'];

    protected $casts = [
        'push_at' => 'datetime',
        'sms_at' => 'datetime',
        'call_at' => 'datetime',

        'scheduled_call_for' => 'datetime',
        'scheduled_sms_for' => 'datetime',
        'scheduled_push_for' => 'datetime',
    ];

    public static function addSuccess($user_id, $content, $title = null, $scheduled_sms_for = null, $scheduled_push_for = null, $scheduled_call_for = null)
    {
        return self::add($user_id, self::TYPE_SUCCESS, $content, $title, $scheduled_sms_for, $scheduled_push_for, $scheduled_call_for);
    }

    public static function add($user_id, $type, $content, $title = null, $scheduled_sms_for = null, $scheduled_push_for = null, $scheduled_call_for = null)
    {
        return self::query()
            ->create([
                'user_id' => $user_id,
                'type' => $type,
                'content' => $content,
                'title' => $title,
                'scheduled_sms_for' => $scheduled_sms_for,
                'scheduled_call_for' => $scheduled_call_for,
                'scheduled_push_for' => $scheduled_push_for,
            ]);
    }

    public static function addInfo($user_id, $content, $title = null, $scheduled_sms_for = null, $scheduled_push_for = null, $scheduled_call_for = null)
    {
        return self::add($user_id, self::TYPE_INFO, $content, $title, $scheduled_sms_for, $scheduled_push_for, $scheduled_call_for);
    }

    public static function addWarning($user_id, $content, $title = null, $scheduled_sms_for = null, $scheduled_push_for = null, $scheduled_call_for = null)
    {
        return self::add($user_id, self::TYPE_WARNING, $content, $title, $scheduled_sms_for, $scheduled_push_for, $scheduled_call_for);
    }

    public static function addDanger($user_id, $content, $title = null, $scheduled_sms_for = null, $scheduled_push_for = null, $scheduled_call_for = null)
    {
        return self::add($user_id, self::TYPE_DANGER, $content, $title, $scheduled_sms_for, $scheduled_push_for, $scheduled_call_for);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeTimeToSms($query)
    {
        return $query->where('scheduled_sms_for', '<=', now());
    }

    public function scopeTimeToCall($query)
    {
        return $query->where('scheduled_call_for', '<=', now());
    }

    public function scopeTimeToPush($query)
    {
        return $query->where('scheduled_push_for', '<=', now());
    }

    public function scopeNotSeen($query)
    {
        return $query->whereNull('seen_at');
    }

    public function scopeSeen($query)
    {
        return $query->whereNotNull('seen_at');
    }

    public function getTypeTextAttribute()
    {
        if ($this->type == self::TYPE_SUCCESS) return 'موفقیت';
        if ($this->type == self::TYPE_INFO) return 'اعلان';
        if ($this->type == self::TYPE_WARNING) return 'هشدار';
        if ($this->type == self::TYPE_DANGER) return 'خطر';

        return 'نامعلوم';
    }

    public function getTypeColorAttribute()
    {
        if ($this->type == self::TYPE_SUCCESS) return 'green';
        if ($this->type == self::TYPE_INFO) return 'blue';
        if ($this->type == self::TYPE_WARNING) return 'pink';
        if ($this->type == self::TYPE_DANGER) return 'red';

        return 'gray';
    }

    public function sendAsSms()
    {
        if (!$this->sms_at) {
            $this->update(['sms_at' => now()]);
            sendSMS([$this->user->mobile], "{$this->content}");
//            sendSMS([$this->user->mobile], "({$this->title})\n{$this->content}");
        }
    }

    public function sendAsPush()
    {
        if (!$this->push_at) {
            $this->update(['push_at' => now()]);
            $regIds = RegId::getRegIds($this->user->mobile);

            // send notification
            $notification = [
                'title' => $this['title'],
                'body' => $this['content'],
            ];
            SendFCM($regIds, [], $notification);

            // send unread count badge
            $count_unread = Notification::query()->notSeen()->where('user_id', $this->user['id'])->count();
            SendFCM($regIds, ['badge' => $count_unread], []);
        }
    }

    public function sendAsCall()
    {
        if (!$this->call_at) {
            $this->update(['call_at' => now()]);
            sendCall("{$this->title}\n{$this->content}", [$this->user->mobile]);
        }
    }
}
