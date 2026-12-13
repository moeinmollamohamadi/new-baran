<?php

namespace App\Http\Livewire\Agent\Navbar;

use App\Models\Notification;
use Livewire\Component;

class ShowNotification extends Component
{
    public function render()
    {
        $user_notifications = Notification::query()->notSeen()
            ->where('user_id',auth()->id())
            ->orderBy('id', 'desc')->limit(5)->get();

        return view('livewire.agent.navbar.show-notification', [

            'user_notifications' => $user_notifications,
        ]);
    }
}
