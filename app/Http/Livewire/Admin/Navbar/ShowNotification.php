<?php

namespace App\Http\Livewire\Admin\Navbar;

use App\Models\Notification;
use Livewire\Component;

class ShowNotification extends Component
{
    public function render()
    {
        $user_notifications = Notification::query()->notSeen()
            ->where('user_id',auth()->id())
            ->orderBy('id', 'desc')
            ->limit(5)->get();

        return view('livewire.admin.navbar.show-notification', [

            'user_notifications' => $user_notifications,
        ]);
    }
}
