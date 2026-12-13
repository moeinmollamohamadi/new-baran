<?php

namespace App\Http\Livewire\Agent;

use App\Jobs\SendConfig;
use App\Models\Advice;
use App\Models\Bargh_Ticket;
use App\Models\DataControlPump;
use App\Models\DevicesControlPump;
use App\Models\Hole;
use App\Models\HoleStatus;
use App\Models\Owner;
use Illuminate\Support\Facades\Http;
use App\Models\PIRAlert;
use Livewire\Component;
use function auth;
use Carbon\Carbon;

class ShowDashboard extends Component
{
    public $hid;
    public $pricebargh;
    public $link_payment;
    public $latestBill = [];


    public function mount()
    {
        if (request('hole_id'))
            $this->hid=request('hole_id');
        elseif (count(auth()->user()->agent->getHoleIds()))
            $this->hid = auth()->user()->agent->getHoleIds()[0];
        else
            $this->hid = 0;
        $this->loadElectricalTickets();

    }

//    public function togglePumpStatus(Hole $hole)
//    {
//        $hole->togglePumpStatus();
//        $hole->refresh();
//    }
//    public function loadElectricalTickets()
//    {
//        $holes = Hole::whereIn('id', auth()->user()->agent->getHoleIds())->get();
//
//        $this->latestBill = []; // ریست قبلی
//
//        foreach ($holes as $hole) {
//            $subscriptionNumber = $hole->Shomare_bargh;
//
//            $data = [
//                "Identity" => ["Token" => env('GHABZINO_KEY')],
//                "Parameters" => [
//                    "ElectricityBillID" => $subscriptionNumber,
//                    "TraceNumber" => ""
//                ]
//            ];
//
//            $response = Http::withHeaders([
//                'Content-Type' => 'application/json',
//                'Accept' => 'application/json'
//            ])->post('https://core.inquiry.ayantech.ir/webservices/core.svc/ElectricityBillInquiry', $data);
//
//            if ($response->ok() && $response->json('Status.Code') === 'G00000') {
//                $params = $response->json('Parameters');
//
//                $this->latestBill[] = (object)[
//                    'hole_id' => $hole->id,
//                    'name' => $params['FullName'] ?? 'مشترک',
//                    'price' => $params['Amount'] ?? 0,
//                    'payment_deadline' => $params['PaymentDate'] ?? null,
//                    'from_date' => $params['PreviousDate'] ?? null,
//                    'to_date' => $params['CurrentDate'] ?? null,
//                    'id_ticket' => $params['BillID'] ?? null,
//                    'link_payment' => isset($params['BillID']) ? "https://saapa.ir/b/{$params['BillID']}" : null,
//                    'is_pay' => isset($params['PaymentID']) ? 1 : 0,
//                ];
//            }
//        }
//    }
    public function loadElectricalTickets()
    {
        $holes = Hole::whereIn('id', auth()->user()->agent->getHoleIds())->get();

        $this->latestBill = [];

        foreach ($holes as $hole) {

            $billID = $hole->Shomare_bargh;


            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '.env('POWER_BILL_TOKEN'),

            ])->post(env('POWER_BILL_API'), [

                'billID' => $billID

            ]);


            if ($response->successful()) {

                $result = $response->json();


                if (($result['success'] ?? false) || isset($result['data'])) {


                    $data = $result['data'];


                    /*
                     |--------------------------------------------------------------------------
                     | ذخیره قبض در دیتابیس
                     |--------------------------------------------------------------------------
                     */

                    Bargh_Ticket::updateOrCreate(

                        [
                            'hole_id' => $hole->id,
                            'id_ticket' => $data['billID'] ?? null,
                        ],


                        [
                            'name' => $data['name'] ?? null,

                            'price' => $data['amount'] ?? 0,


                            'id_payment' => $data['payID'] ?? null,


                            'link_payment' => isset($data['billID'])
                                ? "https://saapa.ir/b/".$data['billID']
                                : null,


                            'is_pay' => isset($data['payID']) ? 1 : 0,


                            'payment_deadline' => $data['paymentDate'] ?? null,


                            'from_date' => $data['fromDate'] ?? null,


                            'to_date' => $data['toDate'] ?? null,


                            // ذخیره کل اطلاعات API
                            'extraInfo' => json_encode($data, JSON_UNESCAPED_UNICODE),

                        ]

                    );



                    /*
                     |--------------------------------------------------------------------------
                     | برای نمایش در Livewire
                     |--------------------------------------------------------------------------
                     */

                    $this->latestBill[] = [

                        'hole_id' => $hole->id,

                        'amount' => $data['amount'] ?? 0,

                        'billID' => $data['billID'] ?? null,

                        'payID' => $data['payID'] ?? null,

                        'date' => $data['date'] ?? null,

                    ];



                    // قبض چاه انتخاب شده

                    if ($hole->id == $this->hid) {


                        $this->pricebargh = $data['amount'] ?? 0;


                        $this->link_payment =
                            isset($data['billID'])
                                ? "https://saapa.ir/b/".$data['billID']
                                : null;

                    }

                }


            } else {


                \Log::error('PowerBill API Error',[

                    'status' => $response->status(),

                    'body' => $response->body()

                ]);

            }

        }
    }
    private function sendCommand($mobile,$command,$hid)
    {

        SendConfig::dispatch($mobile, $command, $hid, 'new', auth()->id());
    }
    public function updated()
    {
        $control_pump=DevicesControlPump::query()
            ->where("hole_id", $this->hid)
            ->first();

        if ($control_pump){
            $this->redirect(route('nAgent.dashboard',['hole_id'=>$this->hid]));
        }

    }


    public function refresh_control_pump($id)
    {
        $control_pump=DevicesControlPump::query()->find($id);

        if ($control_pump){

            $date_control_pump=DataControlPump::query()
                ->where('pump_id',$control_pump->id)
                ->first();
            if (isset($date_control_pump)&&!verta($date_control_pump->updated_at)->diffMinutes() <= 5) {

                $text=null;
                if ($control_pump->sim_number)
                {
                    $mobile=$control_pump->sim_number;
                    $text='st1?'.$control_pump->number.'*cp';
                }else{
                    $mobile=$control_pump->Hole()->HoleMobile;
                    $text='st1?00*cp';
                }

                $hid=$control_pump->hole_id;

                $this->sendCommand($mobile,$text,$hid);

                $this->emit('refresh_sent2');

            }
            else{
                session()->flash('error', 'اطلاعات به تازگی بروزرسانی شده اند.');
            }

        }else{
            session()->flash('error', 'کنترل پمپ یافت نشد.');

        }

    }

    public function render()
    {

        $holes = Hole::query()->whereIn('id', auth()->user()->agent->getHoleIds());

        $owners = Owner::query()
            ->where('hid', $this->hid)
            ->orderBy('DateAbBadi')
            ->get();

        $today = now();

        $currentOwner = null;
        $nextOwner = null;
        $previousOwner = null;

        foreach ($owners as $owner) {

            $start = Carbon::parse($owner->DateAbBadi);

            // پایان زمان آبیاری
            $end = Carbon::parse($owner->DateAbBadi)
                ->addMinutes($owner->HourSum * 60);


            // آبیاری فعلی
            if ($today->between($start, $end)) {
                $currentOwner = $owner;
                continue;
            }


            // آخرین آبیاری گذشته
            if ($end < $today) {
                $previousOwner = $owner;
            }


            // اولین آبیاری آینده
            if ($start > $today && $nextOwner === null) {
                $nextOwner = $owner;
            }
        }

//        $today = now();  // تاریخ امروز
//        $currentOwner = null;  // کشاورز با آبیاری فعلی
//        $nextOwner = null;     // کشاورز با آبیاری بعدی
//        $previousOwner = null; // کشاورز با آخرین آبیاری قبلی
//        $closestPreviousDate = null; // تاریخ نزدیک‌ترین آبیاری قبلی
//
//        foreach ($owners as $owner) {
//
//            if ($owner->DateAbGhabli < $today) {
//                if ($closestPreviousDate === null || $owner->DateAbGhabli > $closestPreviousDate) {
//                    $closestPreviousDate = $owner->DateAbGhabli;
//                    $previousOwner = $owner;
//                }
//            }
//
//            if ($currentOwner === null && $owner->DateAbBadi >= $today) {
//                $currentOwner = $owner;
//            } elseif ($currentOwner !== null && $nextOwner === null && $owner->DateAbBadi > $today) {
//                $nextOwner = $owner;
//            }
//
//            // اگر هر دو کشاورز (فعلی و بعدی) پیدا شدن، می‌تونیم حلقه رو متوقف کنیم
//            if ($previousOwner !== null && $currentOwner !== null && $nextOwner !== null)
//                break;
//
//        }
//

        $hole = Hole::query()->where('id', $this->hid)->first();


        $ghabzbargh = Bargh_Ticket::query()
            ->where('hole_id', $hole->id)
            ->orderBy('id', 'desc')
            ->first();
        if (isset($ghabzbargh)) {
            $this->pricebargh = $ghabzbargh->price;
            $this->link_payment = $ghabzbargh->link_payment;
        }


        $advices = Advice::query()
            ->where('is_accept', 1)
            ->where("hole_id", $this->hid)
//            ->where("agent_id", auth()->user()->agent->id)
            ->wheredate('created_at', '>=', now()->startOfMonth());

        $control_pump=DevicesControlPump::query()
            ->where("hole_id", $this->hid)
            ->first();
        $date_control_pump=null;
        $count_pump_off_day=null;
        $count_pump_off=null;
        $count_ac_off=null;
        $count_ac_off_day=null;

        if ($control_pump)
        {
            $date_control_pump=DataControlPump::query()
                ->where('pump_id',$control_pump->id)
                ->orderBy('id','desc')
                ->first();
            $count_pump_off=$control_pump->GetCountStatusThisMonth();
            $count_ac_off=$control_pump->GetCountPowerThisMonth();
            $count_pump_off_day=$control_pump->GetCountStatusThisDay();
            $count_ac_off_day=$control_pump->GetCountPowerThisDay();
        }


        return view('livewire.agent.show-dashboard', [
            'date_control_pump' => $date_control_pump,
            'control_pump' => $control_pump,

            'currentOwner' => $currentOwner??null,
            'nextOwner' => $nextOwner??null,
            'previousOwner' => $previousOwner??null,

            'holes' => $holes->get(),
            'owners' => $owners,
            'hole' => $hole,
            'advices' => $advices->get(),
            'count_ac_off' => $count_ac_off,
            'count_ac_off_day' => $count_ac_off_day,
            'count_pump_off' => $count_pump_off,
            'count_pump_off_day' => $count_pump_off_day,
//            'count_pump_off' => count(HoleStatus::query()->where('hid', $this->hid)->where('Status', 'OFF')->wheredate('created_at', '>=', now()->startOfMonth())->get()),
            'last_bad_enter' => PIRAlert::query()->where('hid', $this->hid)->orderBy('id', 'desc')->first(),

        ]);

    }


}
