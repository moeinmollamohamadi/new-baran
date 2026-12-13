<?php

namespace App\Http\Livewire;

use Carbon\Carbon;
use DateTimeInterface;
use Hekmatinasser\Verta\Verta;
use Livewire\Component;

class SelectDate extends Component
{
    public $datetime;

    public int $h, $i, $s;
    public int $y, $m, $d;

    public string $modal;
    public string $event;

    public function mount($datetime, $modal, $event = 'dateSelected')
    {
        $this->date = false;
        $this->time = false;

        $this->modal = $modal;
        $this->event = $event;

        $this->datetime = $datetime instanceof DateTimeInterface ? $datetime : Carbon::parse($datetime);

        $this->h = $this->verta->hour;
        $this->i = $this->verta->minute;
        $this->s = $this->verta->second;

        $this->y = $this->verta->year;
        $this->m = $this->verta->month;
        $this->d = $this->verta->day;
    }

    public function getVertaProperty()
    {
        return Verta::instance($this->datetime);
    }

    public function updatingH($value)
    {
        $this->datetime = $this->verta->hour($value)->datetime();
    }

    public function updatingI($value)
    {
        $this->datetime = $this->verta->minute($value)->datetime();
    }

    public function updatingS($value)
    {
        $this->datetime = $this->verta->second($value)->datetime();
    }

    public function updatingY($value)
    {
        $this->datetime = $this->verta->year($value)->datetime();
    }

    public function updatingM($value)
    {
        $this->datetime = $this->verta->month($value)->datetime();
    }

    public function updatingD($value)
    {
        $this->datetime = $this->verta->day($value)->datetime();
    }

    public function getHProperty()
    {
        return $this->verta->hour;
    }

    public function getIProperty()
    {
        return $this->verta->minute;
    }

    public function getSProperty()
    {
        return $this->verta->second;
    }

    public function getYProperty()
    {
        return $this->verta->year;
    }

    public function getMProperty()
    {
        return $this->verta->month;
    }

    public function getDProperty()
    {
        return $this->verta->day;
    }

    public function getBProperty()
    {
        return $this->verta->format('%B');
    }

    public function getCurrentMonthWeekDay($n = 1, $m = 1)
    {
        return Verta::createJalaliDate($this->verta->year, $this->verta->month, 1)->startWeek()->addWeek($n - 1)->addDay($m - 1);
    }

    public function setDate($m, $d)
    {
        $this->datetime = Verta::createJalaliDate($this->y, $m, $d)->datetime();
    }

    public function isSelected($m, $d)
    {
        return $m == verta($this->datetime)->month && $d == verta($this->datetime)->day;
    }

    public function isToday($m, $d)
    {
        return $m == verta()->month && $d == verta()->day;
    }

    public function select()
    {
        $this->emit($this->event, $this->datetime->format('Y-m-d'));
    }

    public function render()
    {
        return view('livewire.select-date');
    }
}
