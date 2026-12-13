<?php

namespace App\Http\Livewire\Api;

use Livewire\Component;
use App\Models\Hole;
use App\Models\Agrihole;
class ShowWeatherStation extends Component
{
    public function refresh(Hole $hole)
    {
        if (verta($hole->updated_at)->diffMinutes() <= 5) {
            $this->now_update = 'به تازگی بروزرسانی شده . بعدا تلاش کنید';
            return;
        }

        $this->sendCommand('st1?-sf', $hole);
        $this->now_update = 'درحال بروز رسانی';
        $this->emit('refresh_sent-' . $hole->id);
    }
    public function render()
    {
        $hids = Agrihole::query()->where('agid', auth()->user()->agricul->id)->pluck('hid');

        $holes = Hole::query()
            ->whereIn("id", $hids)
            ->orderBy('updated_at', 'desc')->take(5);
        return view('livewire.api.show-weather-station',[
        'holes' => $holes->get(),
    ])->layout('layouts.tailwind-api');
    }
}
