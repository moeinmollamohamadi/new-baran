<?php

namespace App\Http\Livewire\Agricul;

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
            ->orderBy('id', 'desc');

//        if ($this->search) {
//            $advices->where('text', 'like', "%$this->search%");
//        }

        return view('livewire.agricul.show-conversations', [

            'conversations' => $conversations->paginate(12),
        ]);

    }
}
