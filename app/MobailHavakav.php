<?php

namespace App ;


use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use function PHPUnit\Framework\isEmpty;
use GuzzleHttp;


class MobailHavakav{

    private static $key = "bs5haaih@niu3@vyi4cr@viiuisj@fnrtsi@2323" ;

    private static function privateAbort($response)
    {
        if ( $response->status() !== 200 )
            abort($response->status() ,$response->json()['message']);
    }
    private static function MobilsResource($Mobils)
    {
        try {
            $arry = [];
            foreach ($Mobils as $Mobil)
                array_push($arry , $Mobil['mobile'] );
            return $arry;
        } catch (\Exception $e)
        {
            dd($e);
        }
    }


    // ========================= start public ======================== //

    public static function AllMobileUsers( )
    {
        try {
            $key = self::$key;


//            ////////
//            $client = new GuzzleHttp\Client();
//            $res = $client->request('GET', "https://havakav.ir/api/$key/all/users");
//
            $res = Http::get( "http://havakav.ir/api/$key/all/users");

            $data =self::MobilsResource(json_decode($res->getBody(), true)) ;

//            return array_unique($data) ?? [];
            return json_decode($res->getBody(), true) ?? [];
        } catch (\Exception $e)
        {
            return null;
        }


    }

}
