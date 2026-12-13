<?php

namespace App\Http\Livewire\Owner;

use App\Models\ab_histoty;
use App\Models\Hole;
use App\Models\Owner;
use Hekmatinasser\Verta\Verta;
use Illuminate\Support\Facades\Auth;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;
use Livewire\WithPagination;
use Monolog\DateTimeImmutable;

class ShowWaterManagement extends Component
{
    use WithPagination;

    public function render()
    {
        $HoleAtribs = Hole::query()->where('id', SessionManager::getHoleId())->first();

        $ab_histories = ab_histoty::
        where('oid', SessionManager::getOwnerId())
            ->orderBy('Created_at', 'desc')
            ->where('Created_at', '>', Verta::createJalaliDate(null, 1, 1)->datetime());

        $AbdehiParvaneh = Owner::query()->select('owners.id as oid', 'holes.id as id', 'holes.AbdehiParvaneh as AbdehiParvaneh', 'Habbeh', 'holes.Name as hName', 'Scan_Nafaghe_Is_Ok')->where('Mobile1', Auth::user()->mobile)->join('holes', 'holes.id', '=', 'owners.hid')->get()[0]['AbdehiParvaneh'];


        return view('livewire.owner.show-water-management',
            [
                'abs' => $this->abs(),
                'WaterLvL' => $this->HoleAtribPrint()['WaterLvl'],
                'abdehiParvaneh' => $this->HoleAtribPrint()['AbdehiParvaneh'],
                'HoleAtribs' => $HoleAtribs,
                'ab_histories' => $ab_histories->paginate(12),
                'HourSum' => Owner::query()->find(SessionManager::getOwnerId())->HourSum,
            ]);
    }

    public function abs()
    {


        $nextab = new DateTimeImmutable($this->personalListPrint()['DateAbBadi']);

        $nextab_start_date = \verta($nextab)->format('Y/m/d');
        $nextab_start_time = $nextab->format('H:i');
        $nextab_hour_sum = $this->personalListPrint()['HourSum'] ?? 0;
        $ab['StartDate'] = $nextab_start_date;
        $ab['StartTime'] = $nextab_start_time;
        $ab['SumHour'] = $nextab_hour_sum;

        $abs[] = $ab;

        //        EndDate  EndTime
        $nextab2 = $nextab->modify('+' . ($this->personalListPrint()['PriodDay'] ?? 0) . ' day');
        //$nextab2 = $nextab->modify('+' . 32 . ' day');
        $nextab2 = $nextab2->modify('+' . ($this->personalListPrint()['HourSum'] ?? 0) . ' hour');
        //$nextab2 = $nextab2->modify('+' . 10 . ' hour');
        $nextab2_start_date = \verta($nextab2)->format('Y/m/d');
        $nextab2_start_time = $nextab2->format('H:i');

        $ab['StartDate'] = $nextab2_start_date;
        $ab['StartTime'] = $nextab2_start_time;
        $ab['SumHour'] = $nextab_hour_sum;

        $abs[] = $ab;

        return $abs;

    }

    public function personalListPrint()
    {
        return $personal = Owner::query()->where('id', SessionManager::getOwnerId())->first()->toArray();
    }

    public function HoleAtribPrint()
    {
        return $HoleAtribs = Hole::query()->where('id', SessionManager::getHoleId())->first()->toArray();
    }
}
