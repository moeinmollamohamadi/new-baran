<?php


namespace Kavoshgaran\Notification;


use App\Models\Notification;
use App\Models\SettingNotification;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\Services\UserNotificationsConfigService;

class NotificationMaker
{
    const CHANNEL_PUSH = 'push';
    const CHANNEL_SMS = 'sms';
    const CHANNEL_CALL = 'call';

    protected $push_at = null;
    protected $sms_at = null;
    protected $call_at = null;

    protected $title;
    protected $text;

    protected $user_id;
    protected $code;
    protected $type;
    protected $enabled = false;

    public function __construct($user_id, $code, $text)
    {
        $this->user_id = $user_id;
        $this->code = $code;
        $this->text = $text;

        $setting = SettingNotification::query()->where('code', $code)->first();


        if ($setting) {

            $this->enabled = $setting->disabled == false;
            $this->type = $setting->type;
            $this->title = $setting->title;

            if (UserNotificationsConfigService::getNotificationConfig($user_id, $code, self::CHANNEL_PUSH))
                if ($setting->push_at)
                    $this->push_at = date('Y-m-d H:i:s', strtotime($setting->push_at));

            if (UserNotificationsConfigService::getNotificationConfig($user_id, $code, self::CHANNEL_SMS))
                if ($setting->sms_at)
                    $this->sms_at = date('Y-m-d H:i:s', strtotime($setting->sms_at));

            if (UserNotificationsConfigService::getNotificationConfig($user_id, $code, self::CHANNEL_CALL))
                if ($setting->call_at)
                    $this->call_at = date('Y-m-d H:i:s', strtotime($setting->call_at));
        }
    }

    public static function make($user_id, $code, $text): self
    {
        return new self($user_id, $code, $text);
    }

    public function register()
    {
        if ($this->enabled)
            if ($this->push_at || $this->sms_at || $this->call_at)
                Notification::add($this->user_id, $this->type, $this->text, $this->title, $this->sms_at, $this->push_at, $this->call_at);
    }

    /**
     * @return mixed|null
     */
    public function getPushAt()
    {
        return $this->push_at;
    }

    /**
     * @return mixed|null
     */
    public function getSmsAt()
    {
        return $this->sms_at;
    }

    /**
     * @return mixed|null
     */
    public function getCallAt()
    {
        return $this->call_at;
    }

    /**
     * @return mixed
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @return mixed
     */
    public function getText()
    {
        return $this->text;
    }

    /**
     * @return mixed
     */
    public function getUserId()
    {
        return $this->user_id;
    }

    /**
     * @param bool $enabled
     */
    public function setEnabled(bool $enabled): void
    {
        $this->enabled = $enabled;
    }
}
