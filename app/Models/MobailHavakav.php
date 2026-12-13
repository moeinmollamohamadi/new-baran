<?php

namespace App\Models;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;


class MobailHavakav
{

    private static $key = "bs5haaih@niu3@vyi4cr@viiuisj@fnrtsi@2323";

    public static function AllMobileUsers()
    {
        $value = Cache::remember('AllMobileUsers', 86400, function () {

            $key = self::$key;

            $response = Http::get("https://havakav.ir/api/$key/all/users");

            $mobiles = $response->json();


            return $mobiles ?? [];
        });
        return $value;
    }

    private static function privateAbort($response)
    {
        if ($response->status() !== 200)
            abort($response->status(), $response->json()['message']);
    }


    // ========================= start public ======================== //

    private static function MobilsResource($Mobils)
    {
        return array_map(function ($Mobil) {
            return [
                'mobile' => $Mobil['mobile'],
            ];

        }, $Mobils);
    }
}
