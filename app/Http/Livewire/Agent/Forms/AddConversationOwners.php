<?php

namespace App\Http\Livewire\Agent\Forms;

use App\Models\Hole;
use App\Models\Owner;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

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
        $owners = $this->getHoleOwnersQuery()->with(['hole', 'user']);

        if ($this->search)
            $owners->where(fn($q) => $q->where('Name', 'like', "%$this->search%")->orWhere('Lname', 'like', "%$this->search%"));

        $holes = Hole::query()
            ->whereIn('id', auth()->user()->agent->getHoleIds());
        if ($this->hid) $owners->where('hid', $this->hid);

        return view('livewire.agent.forms.add-conversation-owners', [
            'owners' => $owners->paginate('12'),
            'hols' => $holes->get(),
        ])
            ->layout('layouts.tailwind-agent');
    }

    public function getHoleOwnersQuery()
    {
        return Owner::query()->whereIn('hid', auth()->user()->agent->getHoleIds());
    }
}
