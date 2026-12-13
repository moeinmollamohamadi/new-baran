<?php

namespace App\Http\Livewire\Owner\Navbar;

use App\Models\Notification;
use Livewire\Component;

class ShowNotification extends Component
{
    public function render()
    {
        $user_notifications = Notification::query()->notSeen()
            ->orderBy('id', 'desc')
            ->where('user_id',auth()->id())
            ->limit(5)->get();

        return view('livewire.owner.navbar.show-notification', [

            'user_notifications' => $user_notifications,
        ]);
    }
}
