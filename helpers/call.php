<?php

use App\Models\CallLog;
use Illuminate\Support\Facades\Log;

if (!function_exists('sendCallSync')) {

    /**
     * @throws SoapFault
     */
    function sendCallSync(string $text, $mobiles, bool $sign = true)
    {
        if ($sign) $text .= "\nکاوشگران آب";

        date_default_timezone_set('Asia/tehran');
        $wsdl = 'https://portal.avanak.ir/webservice3.asmx?WSDL';

        if (is_string($mobiles)) {
            $mobiles = collect([$mobiles]);
        } else {
            $mobiles = collect($mobiles);
        }

        foreach ($mobiles as $mobile) {

            if (!env('MAKE_CALL', true)) continue;

            $client = new SoapClient($wsdl);
            $param = array(
                'userName' => config('services.avanak.username'),
                'password' => config('services.avanak.password'),
                'text' => $text,
                'number' => $mobile,
                'vote' => false,
                'serverid' => '30'
            );

            try {

                $res = $client->QuickSendWithTTS($param);

                if (env('CALL_TO_DATABASE', true)) {

                    $newLog = new CallLog();
                    $newLog->Mobile = $mobile;
                    $newLog->txt = $text;
                    $newLog->save();
                }

                if (env('CALL_TO_LOG', false)) {
                    Log::info("#CALL : $text");
                }

            } catch (Exception $e) {

            }
        }
    }
}

if (!function_exists('sendCall')) {

    function sendCall(string $text, $mobiles, bool $sign = true)
    {
        dispatch(fn() => sendCallSync($text, $mobiles, $sign))->onQueue('high');
    }
}
