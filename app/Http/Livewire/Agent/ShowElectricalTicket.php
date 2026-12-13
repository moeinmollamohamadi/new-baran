<?php

//namespace App\Http\Livewire\Agent;
//
//use App\Models\Bargh_Ticket;
//use App\Models\Hole;
//use Carbon\Carbon;
//use Illuminate\Support\Facades\Http;
//use Livewire\Component;
//use function auth;


//class ShowElectricalTicket extends Component
//{
//    public $hid;
//
//    public function Inquiry()
//    {
//        if ($this->hid) {
//            $hole = Hole::query()
//                ->find($this->hid);
//
//            $data = [
//                "Identity" => ['Token' => '4092992DA49144CFBC04245E84AB3810'],
//                "Parameters" => ['ElectricityBillID' => $hole->Shomare_bargh,]
//            ];
//
////            $response = Http::post('https://core.inquiry.ayantech.ir/webservices/core.svc/ElectricityBillInquiry?content-type=application/json&accept=application/json', $data);
//
//
//            $response = Http::withHeaders([
//                'User-Agent' => 'KavoshgaranAb',
//                'Content-Type' => 'application/json',
//                'Accept' => 'application/json'
//            ])->post('https://core.inquiry.ayantech.ir/webservices/core.svc/ElectricityBillInquiry', $data);
//
//            if ($response->status() == 200 && $response->json()['Status']['Code'] == 'G00000') {
//
//
//
//                $ticketed = Bargh_Ticket::query()
//                    ->where('id_ticket', $response->json()['Parameters']['BillID'])
//                    ->where('price', $response->json()['Parameters']['Amount'])
//                    ->where('name', $response->json()['Parameters']['FullName'])
//                    ->where('hole_id', $hole->id)
//                    ->first();
//
//                if (!isset($ticketed)) {
//                    $ticket = new Bargh_Ticket();
//                    $ticket->hole_id = $hole->id;
//                    $ticket->name = $response->json()['Parameters']['FullName'];
//                    $ticket->price = $response->json()['Parameters']['Amount'];
//                    $ticket->id_payment = $response->json()['Parameters']['PaymentID'];
//                    $ticket->id_ticket = $response->json()['Parameters']['BillID'];
//                    $ticket->is_pay = $response->json()['Parameters']['PaymentID'] ? 0 : 1;
//                    $ticket->payment_deadline = Carbon::parse($response->json()['Parameters']['PaymentDate'])->format('Y-m-d H:i');
//                    $ticket->from_date = Carbon::parse($response->json()['Parameters']['PreviousDate'])->format('Y-m-d H:i');
//                    $ticket->to_date = Carbon::parse($response->json()['Parameters']['CurrentDate'])->format('Y-m-d H:i');
//                    $ticket->totaldays = $response->json()['Parameters']['TotalDays'];
//                    $ticket->insuranceamount = $response->json()['Parameters']['InsuranceAmount'];
//                    $ticket->taxAmount = $response->json()['Parameters']['TaxAmount'];
//                    $ticket->cycle = $response->json()['Parameters']['Cycle'];
//                    $ticket->extraInfo = $response->json()['Parameters']['ExtraInfo'];
//                    $ticket->billpdfurl = $response->json()['Parameters']['BillPdfUrl'];
//                    $ticket->address = $response->json()['Parameters']['Address'];
//                    $ticket->link_payment = 'https://saapa.ir/b/' . $response->json()['Parameters']['BillID'];
//                    $ticket->created_at = now();
//                    $ticket->save();
//                }
//            }
//            $this->redirect(route('nAgent.electrical-ticket'));
//
//        } else {
//            $holes = Hole::query()
//                ->whereIn('id', auth()->user()->agent->getHoleIds())->get();
//
//            foreach ($holes as $hole) {
//                $data = [
//                    "Identity" => ['Token' => '4092992DA49144CFBC04245E84AB3810'],
//                    "Parameters" => ['ElectricityBillID' => $hole->Shomare_bargh,]
//                ];
//
////                $response = Http::post('https://core.inquiry.ayantech.ir/webservices/core.svc/ElectricityBillInquiry?content-type=application/json&accept=application/json', $data);
//
//                $response = Http::withHeaders([
//                    'User-Agent' => 'KavoshgaranAb',
//                    'Content-Type' => 'application/json',
//                    'Accept' => 'application/json'
//                ])->post('https://core.inquiry.ayantech.ir/webservices/core.svc/ElectricityBillInquiry', $data);
//
//                if ($response->status() == 200 && $response->json()['Status']['Code'] == 'G00000') {
//
//                    $ticketed = Bargh_Ticket::query()
//                        ->where('id_ticket', $response->json()['Parameters']['BillID'])
//                        ->where('price', $response->json()['Parameters']['Amount'])
//                        ->where('name', $response->json()['Parameters']['FullName'])
//                        ->where('hole_id', $hole->id)
//                        ->first();
//
//
//                    if (!isset($ticketed)) {
//                        $ticket = new Bargh_Ticket();
//                        $ticket->hole_id = $hole->id;
//                        $ticket->name = $response->json()['Parameters']['FullName'];
//                        $ticket->price = $response->json()['Parameters']['Amount'];
//                        $ticket->id_payment = $response->json()['Parameters']['PaymentID'];
//                        $ticket->id_ticket = $response->json()['Parameters']['BillID'];
//                        $ticket->is_pay = $response->json()['Parameters']['PaymentID'] ? 0 : 1;
//                        $ticket->payment_deadline = Carbon::parse($response->json()['Parameters']['PaymentDate'])->format('Y-m-d H:i');
//                        $ticket->from_date = Carbon::parse($response->json()['Parameters']['PreviousDate'])->format('Y-m-d H:i');
//                        $ticket->to_date = Carbon::parse($response->json()['Parameters']['CurrentDate'])->format('Y-m-d H:i');
//                        $ticket->totaldays = $response->json()['Parameters']['TotalDays'];
//                        $ticket->insuranceamount = $response->json()['Parameters']['InsuranceAmount'];
//                        $ticket->taxAmount = $response->json()['Parameters']['TaxAmount'];
//                        $ticket->cycle = $response->json()['Parameters']['Cycle'];
//                        $ticket->extraInfo = $response->json()['Parameters']['ExtraInfo'];
//                        $ticket->billpdfurl = $response->json()['Parameters']['BillPdfUrl'];
//                        $ticket->address = $response->json()['Parameters']['Address'];
//                        $ticket->link_payment = 'https://saapa.ir/b/' . $response->json()['Parameters']['BillID'];
//                        $ticket->created_at = now();
//                        $ticket->save();
//                    }
//                }
//            }
//
//            $this->redirect(route('nAgent.electrical-ticket'));
//
//        }
//
//    }

//    public function render()
//    {
//
//        $electrical_tickets = Bargh_Ticket::query()
//            ->whereIn('hole_id', auth()->user()->agent->getHoleIds())
//            ->orderBy('id', 'desc');
//
//        $holes = Hole::query()
//            ->whereIn('id', auth()->user()->agent->getHoleIds());
//
//        if ($this->hid)
//            $electrical_tickets->where('hole_id', $this->hid);
//
//
//        return view('livewire.agent.show-electrical-ticket',
//            [
//                'electrical_tickets' => $electrical_tickets->paginate(12),
//                'holes' => $holes->get(),
//            ]);
//    }
//}




namespace App\Http\Livewire\Agent;

use Livewire\Component;
use App\Models\Hole;
use App\Models\Bargh_Ticket;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class ShowElectricalTicket extends Component
{
    public $hid = 0; // چاه انتخابی (0 یعنی همه)
    public $holes;
    public $latestBill = [];

    public function mount()
    {
        // گرفتن همه چاه‌های مرتبط با کاربر
        $this->holes = Hole::whereIn('id', auth()->user()->agent->getHoleIds())->get();

        // هنگام لود صفحه، آخرین قبض‌ها را بگیریم
        $this->Inquiry();
    }


    public function Inquiry()
    {
        $holes = $this->hid && $this->hid != 0
            ? Hole::where('id', $this->hid)->get()
            : $this->holes;

        $this->latestBill = []; // ریست قبوض قبلی

        foreach ($holes as $hole) {
            $subscriptionNumber = $hole->Shomare_bargh;
            if (!$subscriptionNumber) continue;

            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer '.env('POWER_BILL_TOKEN'),
                    'Content-Type'  => 'application/json',
                    'Accept'        => 'application/json',
                ])->post(env('POWER_BILL_API'), [
                    'billID' => $subscriptionNumber,
                ]);

                if ($response->successful()) {

                    $result = $response->json();

                    if (!($result['success'] ?? false)) {
                        continue;
                    }

                    $params = $result['data'];

                    $ticketData = [
                        'hole_id' => $hole->id,
                        'name' => $params['info']['ownerName'] ?? '',
                        'price' => $params['amount'] ?? 0,
                        'id_payment' => $params['payID'] ?? '',
                        'id_ticket' => $params['billID'] ?? '',
                        'payment_deadline' => $params['date'] ?? null,
                        'link_payment' => "https://saapa.ir/b/".$params['billID'],
                        'is_pay' => 0,
                    ];

                    // ذخیره یا بروزرسانی دیتابیس
                    Bargh_Ticket::updateOrCreate(
                        ['id_ticket' => $ticketData['id_ticket']],
                        $ticketData
                    );

                    $this->latestBill[] = (object) $ticketData;
                } else {
                    \Log::warning("API قبضینو ناموفق برای چاه {$hole->id}", ['response' => $response->body()]);
                }
            } catch (\Exception $e) {
                \Log::error("خطا در دریافت قبض چاه {$hole->id}: {$e->getMessage()}");
            }
        }
    }

    public function render()
    {
        $perPage = 12;
        $currentPage = request()->get('page', 1);

        // قبوض
        $bills = collect($this->latestBill)
            ->map(fn($item) => is_array($item) ? (object) $item : $item);

        // اگر چاه انتخاب شده، فقط قبض همان چاه را نشان بده
        if ($this->hid && $this->hid != 0) {
            $bills = $bills->filter(function ($bill) {
                return (int) $bill->hole_id === (int) $this->hid;
            });
        }

        // مرتب‌سازی بر اساس تاریخ قبض
        $bills = $bills
            ->sortByDesc(function ($i) {
                return $i->payment_deadline
                    ? Carbon::parse($i->payment_deadline)
                    : now();
            })
            ->values();

        // اگر صفحه فعلی بعد از فیلتر وجود نداشت، صفحه 1
        $total = $bills->count();

        if (($currentPage - 1) * $perPage >= $total) {
            $currentPage = 1;
        }

        // صفحه‌بندی
        $items = $bills
            ->slice(($currentPage - 1) * $perPage, $perPage)
            ->values();

        $paginated = new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'query' => request()->query()
            ]
        );

        return view('livewire.agent.show-electrical-ticket', [
            'electrical_tickets' => $paginated,
            'holes' => $this->holes
        ]);
    }
}
