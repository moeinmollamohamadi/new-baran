<?php

namespace App\Http\Livewire\Owner;

use App\Models\AbPieces;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\Piece;
use App\Models\SellWater;
use DateTimeImmutable;
use Illuminate\Support\Facades\Auth;
use Kavoshgaran\Notification\NotificationMaker;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use function verta;

class ShowCalendarWater extends Component
{

    public function HoleListPrint()
    {
        return $hole_list = Owner::query()->select('owners.id as oid', 'holes.id as id', 'Habbeh', 'holes.Name as hName', 'Scan_Nafaghe_Is_Ok')->where('Mobile1', Auth::user()->mobile)->join('holes', 'holes.id', '=', 'owners.hid')->get();
    }

    public function SellWater($date)
    {
        $hid = SessionManager::getHoleId();

        $sumHour = $this->personalListPrint()['HourSum'];
        $TotalPrice = $this->HoleAtribPrint()['UnitPrice'];
        $sender_owner = Owner::query()->find(SessionManager::getOwnerId());
        $hname = $this->HoleAtribPrint()['Name'];
        $sender_owner = $sender_owner->Name . " " . $sender_owner->Lname;

        $is_ext = SellWater::query()
            ->where("hid", $hid)
            ->where("owid", SessionManager::getOwnerId())
            ->whereDate("Date_Ab", verta($date)->format('Y/m/d'))
            ->where("Time", verta($date)->format('H:i'))
            ->count();

        if ($is_ext == 0) {

            $newSell = new SellWater;
            $newSell->hid = $hid;
            $newSell->owid = SessionManager::getOwnerId();
            $newSell->Date_Ab = verta($date)->format('Y/m/d');
            $newSell->Time = verta($date)->format('H:i');
            $newSell->sumhours = $sumHour;
            $newSell->TotalPrice = $TotalPrice;
            $newSell->isselled = '0';
            $newSell->save();

            $text = "مقدار {$sumHour} ساعت آب از ایستگاه $hname به ارزش {$TotalPrice} تومان";

            $text .= " از طرف " . $sender_owner;

            $text .= " به فروش میرسد.";

            dispatch(function () use ($hid, $text) {
                $hole_owners = Owner::query()->where("hid", $hid)->get();

                foreach ($hole_owners as $owner) NotificationMaker::make($owner->user->id, 3001, $text)->register();
            });

            $this->redirect(url('/owner/water-transactions'));
        } else {
            $this->redirect(url('/owner/water-transactions'));
//            session()->flash('error', 'آب مورد تظر قبلا فروخته شده است.');
        }

    }

    public function personalListPrint()
    {
        return Owner::query()->where('id', SessionManager::getOwnerId())->first()->toArray();
    }

    public function HoleAtribPrint()
    {
        return Hole::query()->where('id', SessionManager::getHoleId())->first()->toArray();
    }

    public function render()
    {

        $for_sells = SellWater::query()->where("hid", $this->HoleAtribPrint()['id'])->paginate(10);

        $pices = Piece::query()->where('hole_id', SessionManager::getHoleId())->pluck('id')->toArray();

        $ab_oder_pices = AbPieces::query()
            ->whereBetween('piece_id', $pices)
            ->orderByDesc('id')
            ->get();


        return view('livewire.owner.show-calendar-water', [
            'DateAbBadi' => $this->personalListPrint()['DateAbBadi'],
            'abs' => $this->abs(),
            'ab_oder_pices' => $ab_oder_pices,
        ]);
    }

    public function abs()
    {
        $nextab = new DateTimeImmutable($this->personalListPrint()['DateAbBadi']);

        $ab['DateAbGhabli'] = $this->personalListPrint()['DateAbGhabli'];
        $ab['SumHour'] = $this->personalListPrint()['HourSum'] ?? 0;

        $abs[] = $ab;

        $ab['DateAbfeli'] = $this->personalListPrint()['DateAbBadi'];
        $ab['SumHour'] = $this->personalListPrint()['HourSum'] ?? 0;

        $abs[] = $ab;

        $nextab2 = $nextab->modify('+' . ($this->personalListPrint()['PriodDay'] ?? 0) . ' day')->format('Y/n/j H:i:s');
        $ab['DateAbBadi'] = $nextab2;
        $ab['SumHour'] = $this->personalListPrint()['HourSum'] ?? 0;

        $abs[] = $ab;


        return $abs;
    }
}
