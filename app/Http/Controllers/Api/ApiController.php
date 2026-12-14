<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CopmpanyApi;
use Carbon\Carbon;
use Hekmatinasser\Verta\Verta;
use App\Models\DataLight;
use App\Models\HoleWindDirection;

class ApiController extends Controller
{
    public function validateAPIKey($key)
    {
        $company = CopmpanyApi::query()
            ->where('key', $key)
            ->first();

        if (!$company) {
            return response()->json([
                'valid' => false,
                'message' => 'کلید API نامعتبر است یا وجود ندارد.'
            ], 401);
        }

        return null;
    }
    public function ApiSoilMoisture($key, $start, $end, $mobile)
    {
        $validation = $this->validateAPIKey($key);

        if ($validation) {
            return $validation;
        }


        try {

            // تبدیل تاریخ شمسی به میلادی
            $startCarbon = Carbon::instance(Verta::parse($start)->datetime());
            $endCarbon   = Carbon::instance(Verta::parse($end)->datetime());

            // بررسی معتبر بودن بازه زمانی
            if ($startCarbon->gt($endCarbon)) {
                return response()->json([
                    'valid' => false,
                    'message' => 'تاریخ شروع نباید بزرگتر از تاریخ پایان باشد.'
                ], 422);
            }

            // بررسی اختلاف تاریخ‌ها
            if ($startCarbon->diffInMonths($endCarbon) > 1) {
                return response()->json([
                    'valid' => false,
                    'message' => 'فاصله تاریخ‌ها بیشتر از یک ماه است.'
                ], 422);
            }

            // دریافت اطلاعات دستگاه رطوبت خاک
            $device = \App\Models\DevicesSoilMoisture::query()
                ->where('sim_number', $mobile)
                ->orderByDesc('id')
                ->first();

            if (!$device) {
                return response()->json([
                    'valid' => false,
                    'message' => 'دستگاهی با این شماره سیم کارت یافت نشد.'
                ], 404);
            }

            // دریافت اطلاعات سنسور در بازه زمانی
            $data = \App\Models\DataSoilMoisture::query()
                ->where('sensor_id', $device->id)
                ->whereBetween('created_at', [
                    $startCarbon->format('Y-m-d H:i:s'),
                    $endCarbon->format('Y-m-d H:i:s')
                ])
                ->orderBy('created_at', 'asc')
                ->get([
                    'value as soilmoisture',
                    'value2 as soilmoisture2',
                    'temp',
                    'anten as signal_strength',
//                    'sim_charge',
                    'updated_at as date',
//                    'created_at'
                ]);

            // خروجی JSON
            return response()->json([

                'valid' => true,

                'message' => 'اطلاعات با موفقیت دریافت شد.',

                // مشخصات دستگاه
                'device' => [
                    'id' => $device->id,
                    'hole_id' => $device->hole_id,
                    'name' => $device->name,
                    'piece_id' => $device->piece_id,
                    'sim_number' => $device->sim_number,
//                    'sim_charge' => $device->sim_charge,
                    'place' => $device->place,
                    'serial_number' => $device->serial_number,

                    // مشخصات نصب و موقعیت جغرافیایی
                    'Installation_date' => $device->Installation_date,
                    'Lat' => $device->Lat,
                    'Lan' => $device->Lan,
                    'utmx' => $device->utmx,
                    'utmy' => $device->utmy,
                    'zone' => $device->zone,

//                    'created_at' => $device->created_at,
//                    'updated_at' => $device->updated_at,
                ],

                // بازه زمانی درخواست
                'period' => [
                    'start' => $start,
                    'end' => $end,
                    'start_gregorian' => $startCarbon->format('Y-m-d H:i:s'),
                    'end_gregorian' => $endCarbon->format('Y-m-d H:i:s'),
                ],

                // تعداد رکوردها
                'total_records' => $data->count(),

                // اطلاعات رطوبت خاک
                'data' => $data

            ], 200, [], JSON_UNESCAPED_UNICODE);

        } catch (\Throwable $e) {

            return response()->json([
                'valid' => false,
                'message' => 'باعرض پوزش دریافت داده با خطا مواجه شد. (فرمت معتبر تاریخ شمسی: YYYY-MM-DD)',
                'error' => $e->getMessage()
            ], 400);

        }

    }
    public function ApiWaterLevel($key, $start, $end, $mobile)
    {
        $validation = $this->validateAPIKey($key);

        if ($validation) {
            return $validation;
        }


        try {

            // تبدیل تاریخ شمسی به میلادی
            $startCarbon = Carbon::instance(Verta::parse($start)->datetime());
            $endCarbon   = Carbon::instance(Verta::parse($end)->datetime());

            // بررسی معتبر بودن بازه زمانی
            if ($startCarbon->gt($endCarbon)) {
                return response()->json([
                    'valid' => false,
                    'message' => 'تاریخ شروع نباید بزرگتر از تاریخ پایان باشد.'
                ], 422);
            }

            // بررسی اختلاف تاریخ‌ها
            if ($startCarbon->diffInMonths($endCarbon) > 1) {
                return response()->json([
                    'valid' => false,
                    'message' => 'فاصله تاریخ‌ها بیشتر از یک ماه است.'
                ], 422);
            }

            // دریافت اطلاعات دستگاه
            $device = \App\Models\DevicesWaterLevel::query()
                ->where('sim_number', $mobile)
                ->orderByDesc('id')
                ->first();

            if (!$device) {
                return response()->json([
                    'valid' => false,
                    'message' => 'دستگاهی با این شماره سیم کارت یافت نشد.'
                ], 404);
            }

            // دریافت اطلاعات سنسور در بازه زمانی
            $data = \App\Models\DataDeviceWaterLevel::query()
                ->where('device_id', $device->id)
                ->whereBetween('created_at', [
                    $startCarbon->format('Y-m-d H:i:s'),
                    $endCarbon->format('Y-m-d H:i:s')
                ])
                ->orderBy('created_at', 'asc')
                ->get([
                    'saltiness',
                    'oxygen',
                    'height',
                    'temp',
                    'anten as signal_strength',
                    'updated_at as date',
                ]);

            // خروجی JSON
            return response()->json([
                'valid' => true,

                'message' => 'اطلاعات با موفقیت دریافت شد.',

                'device' => [
                    'id' => $device->id,
                    'hole_id' => $device->hole_id,
                    'name' => $device->name,
                    'serial_number' => $device->number,
                    'sim_number' => $device->sim_number,
//                    'sim_charge' => $device->sim_charge,

                    // مشخصات استخر
                    'depth' => $device->depth,
                    'length' => $device->length,
                    'width' => $device->width,
                    'volume' => $device->volume,

                    // موقعیت و مشخصات نصب
                    'place' => $device->place,
                    'distance' => $device->distance,
                    'Installation_date' => $device->Installation_date,
                    'Lat' => $device->Lat,
                    'Lan' => $device->Lan,
                    'utmx' => $device->utmx,
                    'utmy' => $device->utmy,
                    'zone' => $device->zone,

//                    'created_at' => $device->created_at,
//                    'date' => $device->updated_at,
                ],

                'period' => [
                    'start' => $start,
                    'end' => $end,
                    'start_gregorian' => $startCarbon->format('Y-m-d H:i:s'),
                    'end_gregorian' => $endCarbon->format('Y-m-d H:i:s'),
                ],

                'total_records' => $data->count(),

                'data' => $data

            ], 200, [], JSON_UNESCAPED_UNICODE);

        } catch (\Throwable $e) {

            return response()->json([
                'valid' => false,
                'message' => 'باعرض پوزش دریافت داده با خطا مواجه شد. (فرمت معتبر تاریخ شمسی: YYYY-MM-DD)',
                'error' => $e->getMessage()
            ], 400);

        }

    }
    public function ApiWeatherHole($key,$start, $end, $hole_id)
    {
        $validation = $this->validateAPIKey($key);

        if ($validation) {
            return $validation;
        }
        try {
            // 🟢 تاریخ‌های شمسی ورودی کاربر → تبدیل به Carbon
            $startCarbon = Carbon::instance(Verta::parse($start)->datetime());
            $endCarbon   = Carbon::instance(Verta::parse($end)->datetime());

            // 🟢 بررسی اختلاف ماه‌ها
            $diffInMonths = $startCarbon->diffInMonths($endCarbon);
            if ($diffInMonths > 1) {
                return response()->json([
                    'valid'   => false,
                    'message' => '❌ فاصله تاریخ‌ها بیشتر از یک ماه است.'
                ]);
            }

            // 🟢 گرفتن لیست دماها بین این بازه
            $temps = \App\Models\HoleTemp::query()
                ->where('hid', $hole_id)
                ->orderBy('id')
                ->select('temp', 'Date', 'Time')
                ->whereDate('Date', '>=', $startCarbon->toDateString())
                ->whereDate('Date', '<=', $endCarbon->toDateString())
                ->get();
            // 🟢 گرفتن لیست رطوبت ها بین این بازه
            $rotobats = \App\Models\HoleRotobat::query()
                ->where('hid', $hole_id)
                ->orderBy('id')
                ->select('rotobat as humidity', 'Date', 'Time')
                ->whereDate('Date', '>=', $startCarbon->toDateString())
                ->whereDate('Date', '<=', $endCarbon->toDateString())
                ->get();
            // 🟢 گرفتن لیست سرعت باد ها بین این بازه
            $winds = \App\Models\HoleWind::query()
                ->where('hid', $hole_id)
                ->orderBy('id')
                ->select('windspeed', 'Date', 'Time')
                ->whereDate('Date', '>=', $startCarbon->toDateString())
                ->whereDate('Date', '<=', $endCarbon->toDateString())
                ->get();
            $rains = \App\Models\HoleRain::query()
                ->where('hole_id', $hole_id)
                ->select('amount_rain', 'created_at')
                ->where('start_rain', '>=', $startCarbon->format('Y-m-d H:i'))
                ->where('end_rain', '<=', $endCarbon->format('Y-m-d H:i'))
                ->get();
            $wind_directions = HoleWindDirection::query()
                ->orderBy('id')
                ->select('value as wind_direction', 'created_at')
                ->where('hole_id', $hole_id)
                ->whereBetween('created_at',[$startCarbon->format('Y-m-d H:i'), $endCarbon->format('Y-m-d H:i')])
                ->get();

            $lights = DataLight::query()
                ->orderBy('id')
                ->select('value as lux', 'created_at')
                ->where('hole_id', $hole_id)
                ->whereBetween('created_at',[$startCarbon->format('Y-m-d H:i'), $endCarbon->format('Y-m-d H:i')])
                ->get();

            $hole=\App\Models\Hole::query()->find($hole_id);

            // 🟢 برگرداندن خروجی JSON
            return response()->json([
                'valid'      => true,
                'message'    => '✅ فاصله تاریخ‌ها مجاز است.',
                'hole_id'    => $hole_id,
                'hole_name'    =>$hole? $hole->Name:'--',
                'start_date' => $start,
                'end_date'   => $end,
                'diff_days'  => $startCarbon->diffInDays($endCarbon),
                'temps'      => $temps,
                'winds'      => $winds,
                'wind_directions'      => $wind_directions,
                'lux'      => $lights,
                'humidity'      => $rotobats,
                'rains'      => $rains,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'valid'   => false,
                'message' => 'باعرض پوزش دریافت داده با خطا مواجه شد. (فرمت معتبر تاریخ شمسی: YYYY-MM-DD)',
                'error'   => $e->getMessage()
            ], 400);
        }

    }

}
