<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Models\Agent;
use App\Models\Agenthole;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class AddConversationAgents extends Component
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

    public function gotoConversation(Agent $agricul)
    {
        $user = $agricul->user;

        if (!$user) {

            $user = User::query()->create([
                'mobile' => $agricul->Mobile,
                'name' => $agricul->Name_Lname,
            ]);
        }

        $conv = $user->getConversationWith(auth()->user());


        $this->redirectRoute('nAgricul.edit-conversation', $conv);
    }

    public function render()
    {
        $agents = $this->getHoleAgentsQuery()->with(['hole', 'agent']);

        return view('livewire.agricul.forms.add-conversation-agents', [
            'agents' => $agents->paginate('12'),
        ])
            ->layout('layouts.tailwind-agricul');
    }

    public function getHoleAgentsQuery()
    {
        $agents = Agenthole::query()->whereIn('hole_id', auth()->user()->agricul->getHoleIds());
        if ($this->search)
            $agents->whereIn('agent_id', Agent::query()->where('Name_Lname', 'like', "%$this->search%")->pluck('id'));

        return $agents;
    }
}
