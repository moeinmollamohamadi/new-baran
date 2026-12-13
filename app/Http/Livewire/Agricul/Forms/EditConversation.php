<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Models\Conversation;
use App\Models\ConversationMessage;
use App\Models\User;
use Livewire\Component;

class EditConversation extends Component
{
    public $convesation;
    public $message = '';

    public $take = 50;

    protected $listeners = ['loadMore'];

    public function mount(Conversation $conversation)
    {
        $this->convesation = $conversation;
    }

    public function loadMore()
    {

        $this->take += 50;
    }

    public function store()
    {
        if (!$this->message) return;

        ConversationMessage::query()
            ->create([
                'user_id' => auth()->id(),
                'conversation_id' => $this->convesation->id,
                'content' => $this->message,
            ]);
        $this->convesation->updated_at = now();
        $this->convesation->save();

        $this->message = '';
    }

    public function render()
    {
        $user = User::query()->find($this->convesation->user_id);

        if ($this->convesation->user_id == auth()->id()) $user = User::query()->find($this->convesation->contact_id);

        ConversationMessage::query()
            ->where('user_id', '<>', auth()->id())
            ->whereNull('seen_at')
            ->where('conversation_id', $this->convesation->id)
            ->orderByDesc('id')
            ->take($this->take)
            ->update(['seen_at' => now()]);

        $messages = ConversationMessage::query()
            ->where('conversation_id', $this->convesation->id)
            ->orderBy('id');

        return view('livewire.agricul.forms.edit-conversation', [
            'messages' => $messages->cursor(),
            'user' => $user,
        ])
            ->layout('layouts.tailwind-agricul');
    }
}
