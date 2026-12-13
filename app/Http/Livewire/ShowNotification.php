<?php

namespace App\Http\Livewire;

use App\Models\Notification;
use Livewire\Component;
use Livewire\WithPagination;

class ShowNotification extends Component
{
    use WithPagination;

    public $category = 'not-seen';

    protected $queryString = ['category'];

    public function accept(Notification $notif)
    {
        $notif->update(['seen_at' => now()]);
    }

    public function render()
    {
        $user_notifications = Notification::query()
            ->orderBy('id', 'desc')
            ->where('user_id',auth()->id());

        if ($this->category == 'not-seen') $user_notifications->notSeen();
        if ($this->category == 'seen') $user_notifications->seen();

        return view('livewire.show-notification', [

            'user_notifications' => $user_notifications->paginate(15),
        ]);
    }
}
