<?php


namespace App\CodeBase\Repositories\Charge;


use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Melipayamak\MelipayamakApi;

class MeliPayamak
{
    public static function getCharge()
    {

        return Cache::remember('melipayamak567_charge_cache_key_hahah', 15 * 60,
            function () {

                try {
                    $username = config('services.melipayamak.username');
                    $password = config('services.melipayamak.password');

                    $api = new MelipayamakApi($username, $password);
                    $sms = $api->sms();
                    $res = json_decode($sms->getCredit());

                    if ($res->RetStatus != 1) return -1;

                    return intval($res->Value);

                } catch (Exception $e) {
                    Log::error(__NAMESPACE__ . __CLASS__ . __METHOD__ . '@' . __LINE__ . ': ' . $e->getMessage());
                    return -1;
                }

            });
    }
}
