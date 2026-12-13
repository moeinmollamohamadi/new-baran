<?php


namespace Kavoshgaran\Session;


class AlertManager
{
    const SESSION_KEY = 'custom_alert';

    const ERROR_TITLE = 'خطا';
    const INFO_TITLE = 'اطلاعیه';
    const WARNING_TITLE = 'هشدار';
    const SUCCESS_TITLE = 'موفقیت';

    public static function has(): bool
    {
        return session()->has(self::SESSION_KEY);
    }

    public static function get()
    {
        return session()->get(self::SESSION_KEY);
    }

    public static function add(string $color, string $text, string $title = null)
    {
        $alerts = session(self::SESSION_KEY, []);

        $alerts[] = [
            'color' => $color,
            'title' => $title,
            'text' => $text,
        ];

        session()->flash(self::SESSION_KEY, $alerts);
    }

    public static function addWarning(string $text)
    {
        self::add('orange', $text, self::WARNING_TITLE);
    }

    public static function addInfo(string $text)
    {
        self::add('blue', $text, self::INFO_TITLE);
    }

    public static function addError(string $text)
    {
        self::add('red', $text, self::ERROR_TITLE);
    }

    public static function addSuccess(string $text)
    {
        self::add('green', $text, self::SUCCESS_TITLE);
    }

    public static function wrong_password()
    {
        self::addError('رمز عبور صحیح نیست!');
    }

    public static function too_much_temp_pass_requested()
    {
        self::addWarning('بدلیل تقاضای رمز عبور موقت بیش از تعداد مجاز روزانه، ارسال رمز عبور جدید امکان پذیر نمی باشد!');
    }

    public static function invalid_mobile()
    {
        self::addWarning('شماره تلفن همراه وارد شده نامعتبر است!');
    }

    public static function mobile_is_not_registered()
    {
        self::addError('شماره شما در سیستم ثبت نشده است');
    }

    public static function short_password()
    {
        self::addWarning('رمز عبور کوتاه است');
    }

    public static function user_is_not_active()
    {
        self::addWarning('حساب کاربری شما غیرفعال گردیده است!');
    }


    public static function temp_pass_sent()
    {
        self::addInfo('رمز عبور موقت به شماره شما ارسال شد');
    }
}
