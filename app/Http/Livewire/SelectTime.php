<?php

namespace App\Http\Livewire;

use Carbon\Carbon;
use DateTimeInterface;
use Hekmatinasser\Verta\Verta;
use Livewire\Component;

class SelectTime extends Component
{
    public $datetime;

    public int $h, $i, $s;

    public string $modal;
    public string $event;

    public function mount($datetime, $modal, $event = 'timeSelected')
    {
        $this->date = false;
        $this->time = false;

        $this->datetime = $datetime instanceof DateTimeInterface ? $datetime : Carbon::parse($datetime);

        $this->h = $this->verta->hour;
        $this->i = $this->verta->minute;
        $this->s = $this->verta->second;

        $this->modal = $modal;
        $this->event = $event;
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

    public function select()
    {
        $this->emitUp($this->event, $this->datetime->format('H:i:s'));
    }

    public function render()
    {
        return view('livewire.select-time');
    }
}
