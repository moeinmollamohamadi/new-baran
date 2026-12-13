<?php

use App\Models\SmsLog;
use Illuminate\Support\Facades\Log;
use Melipayamak\MelipayamakApi;

if (!function_exists('sendSMSSync')) {

    /**
     * @param array|string $mobiles
     * @param string $text
     * @param bool $sign
     * @param bool $flash
     */
    function sendSMSSync(array|string $mobiles, string $text, bool $sign = true, bool $flash = false): void
    {
//        if ($sign) $text .= "\nکاوشگران آب";

        $api = new MelipayamakApi(
            config('services.melipayamak.username'),
            config('services.melipayamak.password')
        );

        $sms = $api->sms('rest');

        if (is_string($mobiles)) {
            $mobiles = collect([$mobiles]);
        } else {
            $mobiles = collect($mobiles);
        }

        foreach ($mobiles as $mobile) {
            if (env('SMS_TO_DATABASE', true))
                SmsLog::query()->create([
                    'to' => $mobile,
                    'text' => $text,
                    'Date' => date('Y-m-d'),
                    'Time' => date('H:i:s'),
                ]);

            if (env('SMS_TO_LOG', false))
                Log::info('#SMS: ' . $mobile . '@' . date('Y-m-d H:i:s') . ' ' . $text);


            if (!env('SMS_SEND', true)) continue;

            try {
                $response = $sms->send($mobile, config('services.melipayamak.from'), $text, $flash);
            } catch (Exception $e) {
                Log::error(__FUNCTION__ . '@' . $e->getLine() . ': ' . $e->getMessage());
            }
        }
    }
}

if (!function_exists('sendSMS')) {

    /**
     * @param array|string $mobiles
     * @param string $text
     * @param bool $sign
     * @param bool $flash
     */
    function sendSMS(array|string $mobiles, string $text, bool $sign = true, bool $flash = false): void
    {
        dispatch(fn() => sendSMSSync($mobiles, $text, $sign, $flash))->onQueue('high');
    }
}
