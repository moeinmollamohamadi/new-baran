<?php


namespace App\CodeBase\Repositories\Charge;


use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Kavenegar\Exceptions\ApiException;
use Kavenegar\Exceptions\HttpException;
use Kavenegar\KavenegarApi;

class Kavenegar
{
    public static function getCharge()
    {
        return Cache::remember('kavenegar_charge_kslfsdfgbhsmxdfdfcdbsm', 5, function () {

            try {
                return (new KavenegarApi(config('services.kavenegar.key')))->AccountInfo()->remaincredit ?? -1;
            } catch (ApiException $e) {
                // در صورتی که خروجی وب سرویس 200 نباشد این خطا رخ می دهد
                Log::error(__NAMESPACE__ . __CLASS__ . __LINE__ . $e->errorMessage());
                return -1;
            } catch (HttpException $e) {
                // در زمانی که مشکلی در برقرای ارتباط با وب سرویس وجود داشته باشد این خطا رخ می دهد
                Log::error(__NAMESPACE__ . __CLASS__ . __LINE__ . $e->errorMessage());
                return -1;
            } catch (Exception $e) {
                Log::error(__NAMESPACE__ . __CLASS__ . __LINE__ . $e->errorMessage());
                return -1;
            }

        });
    }
}
