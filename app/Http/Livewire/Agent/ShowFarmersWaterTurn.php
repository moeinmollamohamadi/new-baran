<?php

namespace App\Http\Livewire\Agent;

use App\Models\Hole;
use App\Models\Owner;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class ShowFarmersWaterTurn extends Component
{
    use WithPagination;

    public $abiari_period;
    public $habbeh;
    public $hole;
    public $hid = '';
    public $search = '';
    protected $queryString = ['page', 'hid', 'search'];
    protected $listeners = ['setAbiariDate'];
    protected $rules = [
        'abiari_date' => ['required', 'date_format:Y-m-d'],
        'abiari_time' => ['required', 'date_format:H:i:s'],
    ];


//

    public function updatedHid()
    {
        $this->hole = \App\Models\Hole::find($this->hid);
        $this->resetPage();
    }
    public function mount()
    {
        $this->hid = request('hid', 0);
    }

    /*    public function set_hid($hid)
        {
            return redirect(route('nAgent.farmers-water-turn', ['hid'=>$hid]));
        }

        public function set_search($search)
        {

            return redirect(route('nAgent.farmers-water-turn', ['search'=>$search]));
        }


        public function setAbiariDate($abiari_date,$abiari_time,Owner $owner)
        {
            $dateget=explode('/', $abiari_date);
            $dateAbBadi=jalali_to_gregorian($dateget[0],$dateget[1],$dateget[2],'/')." ".$abiari_time;

            $owner->update(['DateAbBadi' => $dateAbBadi]);

            return redirect(route("nAgent.farmers-water-turn"));


        }
    */

    public function Absms(Owner $owner)
    {
        $date = verta($owner->DateAbBadi)->formatJalaliDate();
        $time = verta($owner->DateAbBadi)->formatTime();

        $text = "آبیاری بعدی شما در تاریخ ";
        $text .= $date;
        $text .= "و ساعت ";
        $text .= $time;
        $text .= "است";

        sendSMS([$owner->Mobile1], $text);
    }
    public function calculateDate()
    {
        $this->validate([
            'abiari_period' => 'required',
            'habbeh' => 'required',
        ]);

        if (!$this->hole) {
            session()->flash('error', 'ابتدا یک چاه انتخاب کنید.');
            return;
        }

        // فقط برای محاسبات، از متغیر محلی استفاده کنید
        $ownersForCalculation = Owner::where('hid', $this->hid)
            ->orderBy('DateAbBadi')
            ->get();

        $durationInHours = $this->habbeh * 1.5 * ($this->abiari_period / doubleval($this->hole->Dang));

        $busyPeriods = [];

        foreach ($ownersForCalculation as $owner) {
            if (!$owner->DateAbBadi || !$owner->HourSum) continue;

            $startTime = Carbon::parse($owner->DateAbBadi);
            $endTime = $startTime->copy()->addHours($owner->HourSum);

            $busyPeriods[] = ['start' => $startTime, 'end' => $endTime];
        }

        usort($busyPeriods, function ($a, $b) {
            return $a['start']->lt($b['start']) ? -1 : 1;
        });

        $currentTime = Carbon::now();
        $proposedStartTime = $currentTime;

        foreach ($busyPeriods as $period) {
            if ($proposedStartTime->copy()->addHours($durationInHours)->lte($period['start'])) {
                break;
            }
            $proposedStartTime = $period['end']->copy();
        }

        session()->flash('success', 'بازه زمانی پیشنهادی برای شما ' . verta($proposedStartTime)->format('H:i Y/m/d') . ' می‌باشد.');
    }

    public function render()
    {
        $holes_agent = auth()->user()->agent->getHoleIds();

        $holes = Hole::query()
            ->whereIn('id', $holes_agent);

        $owners = Owner::query()
            ->whereIn('hid', $holes_agent)
            ->orderBy("DateAbBadi", 'desc');

        if ($this->search) {
            $owners->where('Name', 'like', "%$this->search%")
                ->orWhere('Lname', 'like', "%$this->search%");
        }


        if ($this->hid) $owners->where('hid', $this->hid);


        return view('livewire.agent.show-farmers-water-turn', [
            'owners' => $owners->paginate(12),
            'holes' => $holes->get(),
        ]);

    }
}
