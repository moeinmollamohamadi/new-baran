<?php

namespace App\Console;

use App\CodeBase\Repositories\Charge\MeliPayamak;
use App\Events\Device\NewRotobatReceived;
use App\Events\Device\NewTempReceived;
use App\Events\Device\NewWindSpeedReceived;
use App\Http\Integrations\Satplat\Requests\SatplatGetFarms;
use App\Http\Integrations\Satplat\SatplatConnector;
use App\Jobs\SendConfig;
use App\Models\Bargh_Ticket;
use App\Models\CloudCover;
use App\Models\DevicesSoilmoisture;
use App\Models\EmpiricalFrostbiteHistory;
use App\Models\Hole;
use App\Models\HoleRotobat;
use App\Models\HoleTemp;
use App\Models\HoleWind;
use App\Models\Owner;
use App\Models\Piece;
use App\Models\RegId;
use App\Models\TaskUser;
use App\Models\TaskScheduleUser;
use Carbon\Carbon;
use DateTimeImmutable;
use Exception;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator;
use Kavoshgaran\Services\GrowLevelServicesService;
use Kavoshgaran\Services\PestService;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        $schedule
            ->call(fn() => $this->eventGenerator())
            ->everyMinute()
            ->runInBackground();

        $schedule
            ->call(function () {
                dispatch(function () {
                    $charge = MeliPayamak::getCharge();
                    if ($charge < 1000) {
                        sendSMS('09133922491', "اخظار ملی پیامک:\n شار سامانه $charge عدد پیامک میباشد و به زودی به پایان می رسد.");
                    }
                });
            })
            ->daily()
            ->runInBackground();

//        $schedule
//            ->command('hesabfa:sync-invoices')
//            ->everyFiveMinutes()
//            ->runInBackground();

        $schedule
            ->command('initial:setting-notifications')
            ->daily()
            ->runInBackground();

        $schedule
            ->command('alert:disconnected-device')
            ->dailyAt('11:51')
            ->runInBackground();

        $schedule
            ->command('update:ab-cron')
            ->everyMinute()
            ->runInBackground();

        $schedule
            ->command('vip:send-update-cmd')
            ->everyThirtyMinutes()
            ->runInBackground();

        $schedule
            ->command('frostbite:send-update-cmd')
            ->at('21:00:00')
            ->runInBackground();

        // ilidan tested 1399-02-18
        $schedule
            ->command('Rain:Alert')
            ->dailyAt('18:00')
            ->runInBackground();

        // ilidan tested 1399-02-18
        $schedule
            ->command('Wind:Alert')
            ->dailyAt('18:00')
            ->runInBackground();

        //update pieces gdd
        $schedule
            ->command('gdd:update_sum')
            ->dailyAt('11:05')
            ->runInBackground();

        $schedule
            ->command('store:dew_point')
            ->hourly()
            ->runInBackground();

        $schedule
            ->command('store:etc')
            ->dailyAt('23:05')
            ->runInBackground();

        $schedule
            ->command('store:rizesh_javane')
            ->dailyAt('09:05')
            ->runInBackground();

        $this->scheduleBaranCommands($schedule);

        {

            $schedule
                ->command('notification:send_sms')
                ->everyMinute()
                ->runInBackground();

            $schedule
                ->command('notification:send_push')
                ->everyMinute()
                ->runInBackground();

            $schedule
                ->command('notification:send_call')
                ->everyMinute()
                ->runInBackground();

        }

        $this->saveElectricityBillInquiry($schedule);

//        $this->refreshTaskDaily($schedule);

        $this->CloudcoverDaily($schedule);

        $this->SoilMoistureDaily($schedule);

        // very important! update pest census dates
        $schedule
            ->call(fn() => PestService::firePestCensusEvents())
            ->dailyAt('01:00:00')
            ->runInBackground();

        // very important! calculate pest gdd daily
        $schedule
            ->call(fn() => PestService::calculateGddDaily())
            ->dailyAt('01:00:00')
            ->runInBackground();

        // save empirical frostbite possibility to database
        $schedule
            ->call(function () {

                foreach (Hole::query()->cursor() as $hole) {

                    $date = date('Y-m-d', strtotime('yesterday')); //because 3am should save yesterday possibility
                    $pos = EmpiricalFrostbiteCalculator::calculate($hole, $date);

                    $data = [];

                    foreach ($hole->pieces as $piece) {
                        $data[] = [
                            'hole_id' => $hole->id,
                            'piece_id' => $piece->id,
                            'possibility' => $pos->getValue()->getPossibility() / 100.0,
                            'location' => $piece->location,
                        ];
                    }

                    EmpiricalFrostbiteHistory::query()
                        ->createMany($data);
                }
            })
            ->dailyAt('03:00:00')
            ->runInBackground();

        $this->refreshRegIdsDaily($schedule);
        $this->refreshSatplatIds($schedule);
    }

    /**
     * @throws Exception
     */
    protected function eventGenerator()
    {
        {
            $lastTempIdKey = __CLASS__ . 'EventGenerator__lastTempId';

            $lastTempId = Cache::get($lastTempIdKey, HoleTemp::query()->latest('id')->value('id'));

            foreach (HoleTemp::query()->where('id', '>', $lastTempId)->get() as $item) {

                if ($item->hole->Dev_Id) {
                    event(new NewTempReceived($item->hole->Dev_Id, new DateTimeImmutable($item->Date . ' ' . $item->Time), $item->temp));

                    Cache::put($lastTempIdKey, $item->id);
                }
            }
        }

        {
            $lastWindSpeedIdKey = __CLASS__ . 'EventGenerator__lastWindSpeedId';

            $lastWindSpeedId = Cache::get($lastWindSpeedIdKey, HoleWind::query()->latest('id')->value('id'));

            foreach (HoleWind::query()->where('id', '>', $lastWindSpeedId)->get() as $item) {

                if ($item->hole->Dev_Id) {
                    event(new NewWindSpeedReceived($item->hole->Dev_Id, new DateTimeImmutable($item->Date . ' ' . $item->Time), $item->windspeed));

                    Cache::put($lastWindSpeedIdKey, $item->id);
                }
            }
        }

        {
            $lastRotobatIdKey = __CLASS__ . 'EventGenerator__lastRotobatId';

            $lastRotobatId = Cache::get($lastRotobatIdKey, HoleRotobat::query()->latest('id')->value('id'));

            foreach (HoleRotobat::query()->where('id', '>', $lastRotobatId)->get() as $item) {

                if ($item->hole->Dev_Id) {
                    event(new NewRotobatReceived($item->hole->Dev_Id, new DateTimeImmutable($item->Date . ' ' . $item->Time), $item->rotobat));

                    Cache::put($lastRotobatIdKey, $item->id);
                }
            }
        }
    }

    protected function scheduleBaranCommands(Schedule $schedule): void
    {
        //grow level services, by growLevel
        {
            $schedule
                ->call(fn() => GrowLevelServicesService::runDailyEmpiricalFrostbiteCheck())
                ->dailyAt('21:30:00')
                ->runInBackground();

            $schedule
                ->call(fn() => GrowLevelServicesService::runDailyEmpiricalHeatstrokeCheck())
                ->dailyAt('13:00:00')
                ->runInBackground();

            $schedule
                ->call(fn() => GrowLevelServicesService::runDailyLowTempFrostbiteDamageCheck())
                ->dailyAt('07:00:00')
                ->runInBackground();

            $schedule
                ->call(fn() => GrowLevelServicesService::runWeeklyLowTempFrostbiteCheck())
                ->weekly()
                ->at('06:00:00')
                ->runInBackground();

            $schedule
                ->call(fn() => GrowLevelServicesService::runWeeklyPestPossibilityCheck())
                ->days([
                    Schedule::WEDNESDAY,
                ])
                ->at('12:00:00')
                ->runInBackground();

            $schedule
                ->call(fn() => GrowLevelServicesService::runDailyPestPossibilityCheck())
                ->dailyAt('12:00:00')
                ->runInBackground();

            $schedule
                ->call(fn() => GrowLevelServicesService::runDailyPestReportCheck())
                ->dailyAt('11:00:00')
                ->runInBackground();
        }

        $schedule
            ->command('baran:2001')
            ->at('14:00:00')
            ->when($this->checkJalali([7]))
            ->runInBackground();
        $schedule
            ->command('baran:2002')
            ->at('19:00:00')
            ->runInBackground();
        /////2003
        $schedule
            ->command('baran:2004')
            ->at('10:00:00')
            ->when($this->checkJalali([7]))
            ->runInBackground();

        $schedule
            ->command('baran:2005')
            ->at('16:00:00')
            ->runInBackground();

        $schedule
            ->command('baran:2006')
            ->at('09:00:00')
            ->when($this->checkJalali(null, [5, 6]))
            ->runInBackground();
        $schedule
            ->command('baran:2008')
            ->at('14:00:00')
            ->when($this->checkJalali([7]))
            ->runInBackground();
        $schedule
            ->command('baran:2009')
            ->at('00:00:00')
            ->when($this->checkJalali(null, [1, 2]))
            ->runInBackground();
        $schedule
            ->command('baran:2010')
            ->at('20:00:00')
            ->when($this->checkJalali(null, [1, 2]))
            ->runInBackground();
        $schedule
            ->command('baran:2011')
            ->at('19:00:00')
            ->when($this->checkJalali(null, [1, 2]))
            ->runInBackground();
        $schedule
            ->command('baran:2012')
            ->at('19:00:00')
            ->when($this->checkJalali(null, [1, 2]))
            ->runInBackground();
        $schedule
            ->command('baran:2013')
            ->at('19:00:00')
            ->when($this->checkJalali(null, [1, 2]))
            ->runInBackground();
        $schedule
            ->command('baran:2014')
            ->at('07:00:00')
            ->when($this->checkJalali([7], [8, 9, 10, 11, 12]))
            ->runInBackground();
        $schedule
            ->command('baran:2015')
            ->at('10:00:00')
            ->when($this->checkJalali([7], [ 11, 12]))
            ->runInBackground();

        $schedule
            ->command('baran:2016')
            ->at('18:00:00')
            ->runInBackground();
        $schedule
            ->command('baran:2017')
            ->at('18:00:00')
            ->when($this->checkJalali(null, [ 1, 2, 3, 4, 5]))
            ->runInBackground();
        $schedule
            ->command('baran:2018')
            ->at('00:00:00')
            ->runInBackground();
        $schedule
            ->command('baran:2019')
            ->at('00:00:00')
            ->when($this->checkJalali(null, [3, 4, 5, 6, 7]))
            ->runInBackground();
        $schedule
            ->command('baran:2020')
            ->at('16:00:00')
            ->when($this->checkJalali(null, [3, 4, 5, 6]))
            ->runInBackground();
        $schedule
            ->command('baran:2021')
            ->at('15:00:00')
            ->when($this->checkJalali([7], [3, 4, 5, 6]))
            ->runInBackground();
        $schedule
            ->command('baran:2022')
            ->at('15:00:00')
            ->when($this->checkJalali([7], [3, 4, 5, 6]))
            ->runInBackground();
        $schedule
            ->command('baran:2025')
            ->at('08:00:00')
            ->when($this->checkJalali([3], [11, 12]))
            ->runInBackground();
        $schedule
            ->command('baran:2026')
            ->at('08:00:00')
            ->when($this->checkJalali([3], [11, 12]))
            ->runInBackground();
        $schedule
            ->command('baran:2031')
            ->at('16:00:00')
            ->when($this->checkJalali([7], [4, 5,6]))
            ->runInBackground();
        $schedule
            ->command('baran:2033')
            ->at('9:00:00')
            ->when($this->checkJalali([4], [12]))
            ->runInBackground();




        $schedule
            ->command('baran:2049')
            ->daily()
            ->at('17:30:00')
            ->runInBackground();

        $schedule
            ->command('baran:2050')
            ->at('17:20:00')
            ->when($this->checkJalali(null, [3, 4, 5, 6, 7]))
            ->runInBackground();

    }

    public function checkJalali(array $daysOfWeek = null, array $months = null)
    {
        if (!$daysOfWeek && !$months) return true;

        if (!$daysOfWeek) return in_array(verta()
            ->month, $months);

        if (!$months) return in_array((verta()
                ->dayOfWeek + 1), $daysOfWeek);

        return in_array(verta()
                ->month, $months) && in_array((verta()
                    ->dayOfWeek + 1), $daysOfWeek);
    }

//    protected function saveElectricityBillInquiry(Schedule $schedule): void
//    {
//        $schedule
//            ->call(function () {
//                dispatch(function () {
//                    $holes = Hole::query()->get();
//
//                    foreach ($holes as $hole) {
//
//                        $data = [
//                            "Identity" => ['Token' => config('services.ayantech.token')],
//                            "Parameters" => ['ElectricityBillID' => $hole->Shomare_bargh,]
//                        ];
//
//                        $response = Http::post('https://core.inquiry.ayantech.ir/webservices/core.svc/ElectricityBillInquiry?content-type=application/json&accept=application/json', $data);
//
//                        if ($response->status() == 200 && $response->json()['Status']['Code'] == 'G00000') {
//
//                            $ticketed = Bargh_Ticket::query()
//                                ->where('id_ticket', $response->json()['Parameters']['BillID'])
//                                ->where('price', $response->json()['Parameters']['Amount'])
//                                ->where('name', $response->json()['Parameters']['FullName'])
//                                ->where('hole_id', $hole->id)
//                                ->first();
//
//                            if (!isset($ticketed)) {
//                                $ticket = new Bargh_Ticket();
//
//                                $ticket->hole_id = $hole->id;
//                                $ticket->name = $response->json()['Parameters']['FullName'];
//                                $ticket->price = $response->json()['Parameters']['Amount'];
//                                $ticket->id_payment = $response->json()['Parameters']['PaymentID'];
//                                $ticket->id_ticket = $response->json()['Parameters']['BillID'];
//                                $ticket->is_pay = $response->json()['Parameters']['PaymentID'] ? 0 : 1;
//                                $ticket->payment_deadline = Carbon::parse($response->json()['Parameters']['PaymentDate'])->format('Y-m-d H:i');
//                                $ticket->from_date = Carbon::parse($response->json()['Parameters']['PreviousDate'])->format('Y-m-d H:i');
//                                $ticket->to_date = Carbon::parse($response->json()['Parameters']['CurrentDate'])->format('Y-m-d H:i');
//                                $ticket->totaldays = $response->json()['Parameters']['TotalDays'];
//                                $ticket->insuranceamount = $response->json()['Parameters']['InsuranceAmount'];
//                                $ticket->taxAmount = $response->json()['Parameters']['TaxAmount'];
//                                $ticket->cycle = $response->json()['Parameters']['Cycle'];
//                                $ticket->extraInfo = $response->json()['Parameters']['ExtraInfo'];
//                                $ticket->billpdfurl = $response->json()['Parameters']['BillPdfUrl'];
//                                $ticket->address = $response->json()['Parameters']['Address'];
//                                $ticket->link_payment = 'https://saapa.ir/b/' . $response->json()['Parameters']['BillID'];
//                                $ticket->created_at = now();
//                                $ticket->save();
//                            }
//                        }
//
//                    }
//                });
//            })
//            ->weekly()
//            ->runInBackground();
//    }
    protected function saveElectricityBillInquiry(Schedule $schedule): void
    {
        $schedule
            ->call(function () {

                dispatch(function () {

                    $holes = Hole::query()->get();


                    foreach ($holes as $hole) {


                        // اگر شماره برق نداشت رد شود
                        if (!$hole->Shomare_bargh) {
                            continue;
                        }


                        $response = Http::withHeaders([
                            'Content-Type' => 'application/json',
                            'Accept' => 'application/json',
                            'Authorization' => 'Bearer ' . env('POWER_BILL_TOKEN'),

                        ])->post(env('POWER_BILL_API'), [

                            'billID' => $hole->Shomare_bargh

                        ]);

                        if ($response->successful()) {


                            $result = $response->json();



                            if (($result['success'] ?? false) || isset($result['data'])) {


                                $data = $result['data'];



                                Bargh_Ticket::updateOrCreate(

                                    [

                                        'hole_id' => $hole->id,

                                        'id_ticket' => $data['billID'] ?? null,

                                    ],


                                    [

                                        'name' => $data['name'] ?? null,


                                        'price' => $data['amount'] ?? 0,


                                        'id_payment' => $data['payID'] ?? null,


                                        'is_pay' => empty($data['payID']) ? 1 : 0,


                                        'link_payment' => isset($data['billID'])
                                            ? 'https://saapa.ir/b/' . $data['billID']
                                            : null,


                                        'payment_deadline' => $data['paymentDate'] ?? null,


                                        'from_date' => $data['fromDate'] ?? null,


                                        'to_date' => $data['toDate'] ?? null,


                                        'totaldays' => $data['totalDays'] ?? null,


                                        'insuranceamount' => $data['insuranceAmount'] ?? null,


                                        'taxAmount' => $data['taxAmount'] ?? null,


                                        'cycle' => $data['cycle'] ?? null,


                                        'billpdfurl' => $data['billPdfUrl'] ?? null,


                                        'address' => $data['address'] ?? null,


                                        'extraInfo' => json_encode(
                                            $data,
                                            JSON_UNESCAPED_UNICODE
                                        ),


                                        'created_at' => now(),

                                    ]

                                );


                            }


                        } else {


                            \Log::error('Power Bill API Error', [

                                'hole_id' => $hole->id,

                                'status' => $response->status(),

                                'body' => $response->body(),

                            ]);

                        }


                    }


                });


            })
            ->weekly()
            ->runInBackground();
    }

//    protected function refreshTaskDaily(Schedule $schedule): void
//    {
//
//        $schedule
//            ->call(function () {
//                dispatch(function () {
//                    TaskScheduleUser::query()
//                        ->whereNotNull('repetition')
//                        ->whereDate('due_start_at', '<=', now())
//                        ->whereDate('due_end_at', '>=', now())
//                        ->chunk(100, function ($items) {
//
//                            foreach ($items as $item) {
//                                if ($item->user_id) {
//                                    $owner = Owner::query()->find($item->user_id);
//                                    if ($item->piece_id) {
//                                        $task = new TaskUser();
//                                        $task->title = $item->title;
//                                        $task->updated_at = now();
//                                        $task->created_at = now();
//                                        $task->user_id = $owner->user->id;
//                                        $task->piece_id = $item->piece_id;
//                                        $task->is_systematic = 0;
//                                        $task->due_end_at = $item->due_end_at;
//                                        $task->due_start_at = $item->due_start_at;
//                                        $task->save();
//
//                                    } else {
//                                        foreach ($owner->pieces as $piece) {
//                                            $owner = Owner::query()->with(['pieces', 'user'])->find($item->user_id);
//                                            $task = new TaskUser();
//                                            $task->title = $item->title;
//                                            $task->updated_at = now();
//                                            $task->created_at = now();
//                                            $task->user_id = $owner->user->id;
//                                            $task->piece_id = $piece->id;
//                                            $task->is_systematic = 0;
//                                            $task->due_end_at = $item->due_end_at;
//                                            $task->due_start_at = $item->due_start_at;
//                                            $task->save();
//                                        }
//                                    }
//                                } else {
//                                    Owner::query()->with(['pieces', 'user'])->chunk(100, function ($owners) use ($item) {
//                                        foreach ($owners as $owner) {
//                                            foreach ($owner->pieces as $piece) {
//                                                if($owner->user){
//
//                                                    $task = new TaskUser();
//                                                    $task->title = $item->title;
//                                                    $task->updated_at = now();
//                                                    $task->created_at = now();
//                                                    $task->user_id = $owner->user->id;
//                                                    $task->piece_id = $piece->id;
//                                                    $task->is_systematic = 1;
//                                                    $task->due_end_at = $item->due_end_at;
//                                                    $task->due_start_at = $item->due_start_at;
//
//                                                    $task->save();
//
//
//                                                }
//                                            }
//                                        }
//                                    });
//                                }
//                                $item->due_end_at = Carbon::parse($item->due_end_at)->addMinutes($item->repetition);
//                                $item->due_start_at = Carbon::parse($item->due_start_at)->addMinutes($item->repetition);
//                                $item->save();
//                            }
//                        });
//                });
//            })
//            ->dailyAt('00:45')
//            ->runInBackground();
//
//    }

    protected function CloudcoverDaily(Schedule $schedule): void
    {
        $schedule
            ->call(function () {
                dispatch(function () {
                    Hole::query()
                        ->chunk(50, function ($holes) {
                            foreach ($holes as $hole) {

                                $now=now()->toDateTimeImmutable();
                                $current= $hole->ForecastCurrent_weatherApi($now);


                                if (!$current) return;

                                CloudCover::query()->create([
                                    'hole_id' => $hole->id,
                                    'cloudcover' => $current['cloud_cover'],
                                    'updated_at' => now(),
                                    'created_at' => now(),
                                ]);

                            }
                        });
                });
            })
            ->everySixHours()
            ->runInBackground();
    }

    protected function refreshRegIdsDaily(Schedule $schedule): void
    {
        $schedule
            ->call(function () {
                dispatch(function () {
                    RegId::query()
                        ->select('reg_id')
                        ->chunk(500, function ($regs) {

                            SendFCM($regs->pluck('reg_id'), ['ping' => 'pong']);

                        });
                });
            })
            ->dailyAt('02:00')
            ->runInBackground();
    }

    protected function refreshSatplatIds(Schedule $schedule): void
    {
        $schedule
            ->call(function () {
                dispatch(function () {
                    $con = new SatplatConnector();
                    $req = new SatplatGetFarms();
                    $res = $con->send($req)->throw()->json();

                    $ids = [];

                    foreach ($res as $farm) $ids[] = $farm['id'];

                    Piece::query()->whereNotIn('sat_plat_id ', $ids)->update(['sat_plat_id' => null]);
                });
            })
            ->dailyAt('04:00')
            ->runInBackground();
    }

    protected function SoilMoistureDaily(Schedule $schedule): void
    {
        $schedule
            ->call(function () {
                dispatch(function () {
                    $soilmoistures = DevicesSoilmoisture::query()
                        ->where('vip', 1)
                        ->chunk(100, function ($soilmoistures) {
                            foreach ($soilmoistures as $soilmoisture) {

                                $command = 'sol?' . $soilmoisture->serial_number . '-sf';

                                $hole = Hole::query()->find($soilmoisture->hole_id);

                                $mobile = null;


                                if ($soilmoisture->sim_number) {
                                    $mobile = $soilmoisture->sim_number;
                                } elseif ($hole) {


                                    $mobile = $hole->HoleMobile;
                                }

                                SendConfig::dispatch($mobile, $command, $hole->id, 'new', 18);
                                sleep(600); // مکث 10 دقیقه (600 ثانیه)

                            }
                        });
                });
            })
            ->dailyAt('15:30')
            ->runInBackground();
    }

    protected function SaveApiData(Schedule $schedule): void
    {
        $schedule
            ->call(function () {

                $now = now()->toDateTimeImmutable();

                // زمان مربوط به یک ساعت قبل
                $startTime = now()->subHour()->startOfHour();
                $endTime = (clone $startTime)->addHour();

                Hole::query()
                    ->where('get_api',1)
                    ->orderBy('id','desc')
                    ->chunk(50, function ($holes) use ($now, $startTime, $endTime) {

                        foreach ($holes as $hole) {

                            // دریافت اطلاعات هواشناسی
                            $data = $hole->ForecastPastHourly_weatherApi($now);

                            if (!$data) {
                                continue;
                            }

                            $date = $startTime->format('Y-m-d');
                            $time = $startTime->format('H:i:s');

                            $startHour = $startTime->format('H:i:s');
                            $endHour = $endTime->format('H:i:s');

                            DB::transaction(function () use (
                                $hole,
                                $data,
                                $date,
                                $time,
                                $startHour,
                                $endHour
                            ) {

                                $data = $data[0] ?? [];
                                // ذخیره دما
                                if (
                                    isset($data['temp']) &&
                                    !HoleTemp::where('hid', $hole->id)
                                        ->whereDate('Date', $date)
                                        ->whereTime('Time', '>=', $startHour)
                                        ->whereTime('Time', '<', $endHour)
                                        ->exists()
                                ) {
                                    HoleTemp::create([
                                        'hid' => $hole->id,
                                        'Dev_id' => $hole->Dev_Id,
                                        'temp' => $data['temp'],
                                        'Date' => $date,
                                        'Time' => $time,
                                        'is_api' => 1,
                                    ]);
                                }

                                // ذخیره رطوبت
                                if (
                                    isset($data['humidity']) &&
                                    !HoleRotobat::where('hid', $hole->id)
                                        ->whereDate('Date', $date)
                                        ->whereTime('Time', '>=', $startHour)
                                        ->whereTime('Time', '<', $endHour)
                                        ->exists()
                                ) {
                                    HoleRotobat::create([
                                        'hid' => $hole->id,
                                        'Dev_id' => $hole->Dev_Id,
                                        'rotobat' => $data['humidity'],
                                        'Date' => $date,
                                        'Time' => $time,
                                        'is_api' => 1,
                                    ]);
                                }

                                // ذخیره سرعت باد
                                if (
                                    isset($data['wind_speed']) &&
                                    !HoleWind::where('hid', $hole->id)
                                        ->whereDate('Date', $date)
                                        ->whereTime('Time', '>=', $startHour)
                                        ->whereTime('Time', '<', $endHour)
                                        ->exists()
                                ) {
                                    HoleWind::create([
                                        'hid' => $hole->id,
                                        'Dev_id' => $hole->Dev_Id,
                                        'windspeed' => $data['wind_speed'],
                                        'Date' => $date,
                                        'Time' => $time,
                                        'is_api' => 1,
                                    ]);
                                }
                            });
                        }
                    });

            })
            ->hourly()
            ->withoutOverlapping()
            ->runInBackground();
    }

    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }

}
