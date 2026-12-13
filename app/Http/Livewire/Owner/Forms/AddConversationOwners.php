<?php

namespace App\Http\Livewire\Owner\Forms;

use App\Models\Hole;
use App\Models\Owner;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class AddConversationOwners extends Component
{
    use WithPagination;

    public string $search = '';
    public $hid = '';


    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->hid = request('hid');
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

        $this->redirectRoute('nAgent.edit-conversation', $conv);
    }

    public function render()
    {
        $owners = $this->getHoleOwnersQuery();

        if ($this->search)
            $owners->where(fn($q) => $q->where('Name', 'like', "%$this->search%")->orWhere('Lname', 'like', "%$this->search%"));

        $holes = Hole::query()
            ->whereIn('id', auth()->user()->owners->load('hole'));
        if ($this->hid) $owners->where('hid', $this->hid);

        return view('livewire.owner.forms.add-conversation-owners', [
            'owners' => $owners->paginate('12'),
            'hols' => $holes->get(),
        ])
            ->layout('layouts.tailwind-owner');
    }

    public function getHoleOwnersQuery()
    {
        return Owner::query()->where('hid', session('hid'));
    }

}
