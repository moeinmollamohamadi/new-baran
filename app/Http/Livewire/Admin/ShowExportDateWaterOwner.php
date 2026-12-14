<?php

namespace App\Http\Livewire\Admin;

use App\Models\ab_histoty;
use App\Models\Owner;
use App\Models\Piece;
use Carbon\Carbon;
use Hekmatinasser\Verta\Verta;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;

class ShowExportDateWaterOwner extends Component
{
    public $owner;
    public $hole;
    public $pieces;
    public $HourSum;
    public $startDate;
    public $endDate;

    public function mount(Owner $owner)
    {
        $this->owner = $owner;
        $this->hole=$owner->hole;
        $this->HourSum = $this->owner->HourSum;
        $this->pieces = Piece::query()
            ->where('owner_id', $this->owner->id)
            ->where('hole_id', $this->hole->id)
            ->get();

    }
    public function getAbHistories()
    {
        // تاریخ امروز به شمسی
        $today = Verta::now();

        // تعیین سال شروع سال آبی
        $startYear = $today->month >= 7
            ? $today->year
            : $today->year - 1;

        // اول مهر سال شروع به میلادی
        $this->startDate = Carbon::parse(
            Verta::createJalali($startYear, 7, 1, 0, 0, 0)
                ->datetime()
        );

        // اول مهر سال بعد به میلادی
        $this->endDate = Carbon::parse(
            Verta::createJalali($startYear + 1, 7, 1, 0, 0, 0)
                ->datetime()
        );

        $ab_histories= ab_histoty::query()
            ->where('oid', $this->owner->id)
            ->where('Created_at', '>=', $this->startDate)
            ->where('Created_at', '<', $this->endDate)
            ->orderBy('Created_at', 'desc')
            ->get();
        return $ab_histories;
    }
    function decimalToHoursMinutes($decimalHours) {


        //$minutes=$decimalHours*60;
        //$hours = floor($minutes / 60);
        //$remainingMinutes = $minutes % 60;

        if ($decimalHours < 0) {
            return ['hours' => 0, 'minutes' => 0];
        }

        $hours = floor($decimalHours);
        $minutes = floor(($decimalHours - $hours) * 60);

        $minutesDecimal = $minutes / 60;
        $time = $hours.':'. $minutes.':'.round($minutesDecimal,0);

        return $time;

    }

    public function render()
    {
        $ab_histories = $this->getAbHistories();

        return view('livewire.admin.show-export-date-water-owner',[
            'ab_histories'=>$ab_histories,
        ])->layout('layouts.tailwind-admin');
    }
}
