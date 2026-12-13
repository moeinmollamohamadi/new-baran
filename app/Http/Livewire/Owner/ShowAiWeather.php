<?php

namespace App\Http\Livewire\Owner;

use App\Models\Hole;
use Kavoshgaran\Session\SessionManager;
use Livewire\Component;

class ShowAiWeather extends Component
{
    public function render()
    {
        $hole = Hole::query()->find(SessionManager::getHoleId());

        $now=now()->toDateTimeImmutable();
        $daily_ai=$hole->ForecastDaily_Ai($now);

        return view('livewire.owner.show-ai-weather',['daily_ai'=>$daily_ai])->layout('layouts.tailwind-owner');
    }
}
