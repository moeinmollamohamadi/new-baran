<?php

namespace App\Http\Livewire\Agent\Forms;

use App\Models\Agent;
use App\Models\Agenthole;
use App\Models\Hole;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class AddConversationAgents extends Component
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


        $this->redirectRoute('nAgent.edit-conversation', $conv);
    }

    public function render()
    {
        $agents = $this->getHoleAgentsQuery()->with(['hole', 'agent']);

        $hols = Hole::query()
            ->whereIn('id', auth()->user()->agent->getHoleIds());
        if ($this->hid) $agents->where('hole_id', $this->hid);

        return view('livewire.agent.forms.add-conversation-agents', [
            'agents' => $agents->paginate('12'),
            'hols' => $hols->get(),
        ])
            ->layout('layouts.tailwind-agent');
    }

    public function getHoleAgentsQuery()
    {
        $agents = Agenthole::query()->whereIn('hole_id', auth()->user()->agent->getHoleIds());
        if ($this->search)
            $agents->whereIn('agent_id', Agent::query()->where('Name_Lname', 'like', "%$this->search%")->pluck('id'));

        return $agents;
    }
}
