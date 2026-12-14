<?php

namespace App\Jobs;

use App\CodeBase\Repositories\Charge\MeliPayamak;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Kavenegar\Exceptions\ApiException;
use Kavenegar\Exceptions\HttpException;
use Kavenegar\KavenegarApi;

class SendPasswordSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    const ONE_HOUR_TTL = 60 * 60;
    private const TEMPLATE = 'password';
    private const API_MELIPAYAMAK = 'melipayamak';
    private const API_KAVENEGAR = 'kavenegar';
    private string $mobile;
    private string $pass;

    public function __construct($mobile, $pass)
    {
        $this->mobile = $mobile;
        $this->pass = $pass;
    }

    public function handle()
    {
        $cache_key = "auth:login:password:last:api:$this->mobile";

        $last = cache($cache_key, self::API_KAVENEGAR);
        $next = ($last == self::API_KAVENEGAR) ? self::API_MELIPAYAMAK : self::API_KAVENEGAR;
        cache([$cache_key => $next], self::ONE_HOUR_TTL);
        Log::info(MeliPayamak::getCharge());

        if ($last == self::API_KAVENEGAR && MeliPayamak::getCharge() > 2) {

            $message = "رمز عبور شما: {$this->pass}";

            sendSMS($this->mobile, $message, true, true);
        } else {

            if (!env('SMS_SEND', true)) return;

            try {
                $api = new KavenegarApi(config('services.kavenegar.key'));
                $api->VerifyLookup($this->mobile, $this->pass, null, null, self::TEMPLATE);
            } catch (ApiException $e) {
                // در صورتی که خروجی وب سرویس 200 نباشد این خطا رخ می دهد
                Log::error(__NAMESPACE__ . __CLASS__ . __METHOD__ . '@' . __LINE__ . ': ' . $e->errorMessage());
            } catch (HttpException $e) {
                // در زمانی که مشکلی در برقرای ارتباط با وب سرویس وجود داشته باشد این خطا رخ می دهد
                Log::error(__NAMESPACE__ . __CLASS__ . __METHOD__ . '@' . __LINE__ . ': ' . $e->errorMessage());
            }
        }
    }
}
