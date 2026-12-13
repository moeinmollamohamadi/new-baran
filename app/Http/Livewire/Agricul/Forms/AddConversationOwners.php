<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Models\Owner;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class AddConversationOwners extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function gotoConversation(Owner $agricul)
    {
        $user = $agricul->user;

        if (!$user) {

            $user = User::query()->create([
                'mobile' => $agricul->Mobile,
                'name' => $agricul->Name . ' ' . $agricul->Lname,
            ]);
        }

        $conv = $user->getConversationWith(auth()->user());


        $this->redirectRoute('nAgricul.edit-conversation', $conv);
    }

    public function render()
    {
        $owners = $this->getHoleOwnersQuery()->with(['hole', 'user']);

        if ($this->search)
            $owners->where(fn($q) => $q->where('Name', 'like', "%$this->search%")->orWhere('Lname', 'like', "%$this->search%"));

        return view('livewire.agricul.forms.add-conversation-owners', [
            'owners' => $owners->paginate('12'),
        ])
            ->layout('layouts.tailwind-agricul');
    }

    public function getHoleOwnersQuery()
    {
        return Owner::query()->whereIn('hid', auth()->user()->agricul->getHoleIds());
    }
}
