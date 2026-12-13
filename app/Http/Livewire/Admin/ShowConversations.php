<?php

namespace App\Http\Livewire\Admin;

use App\Models\Conversation;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class ShowConversations extends Component
{
    use WithPagination;

    public string $search = '';
    protected $queryString = ['page', 'search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function delete(Conversation $advice)
    {
        $advice->delete();
    }

    public function render()
    {
        $conversations = Conversation::query()
            ->where("user_id", Auth::id())
            ->orWhere("contact_id", Auth::id())
            ->orderBy('updated_at', 'desc');

        return view('livewire.admin.show-conversations', [
            'conversations' => $conversations->paginate(30),
        ]);

    }
}
