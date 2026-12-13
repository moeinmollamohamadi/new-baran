<?php

namespace App\Http\Livewire\Agent\Forms;

use App\Models\Agricul;
use App\Models\Agrihole;
use App\Models\Hole;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class AddConversationAgriculs extends Component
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

    public function gotoConversation(Agricul $agricul)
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
        $agriculs = $this->getHoleAgriculsQuery()->with(['hole', 'agricul']);

        $holes = Hole::query()
            ->whereIn('id', auth()->user()->agent->getHoleIds());
        if ($this->hid)
            $agriculs->where('hid', $this->hid);


        return view('livewire.agent.forms.add-conversation-agriculs', [
            'agriculs' => $agriculs->paginate('12'),
            'hols' => $holes->get(),
        ])
            ->layout('layouts.tailwind-agent');
    }

    public function getHoleAgriculsQuery()
    {
        $agriculs = Agrihole::query()->whereIn('hid', auth()->user()->agent->getHoleIds());
        if ($this->search)
            $agriculs->whereIn('agid', Agricul::query()->where(fn($q) => $q->where('Name', 'like', "%$this->search%")->orWhere('Lname', 'like', "%$this->search%"))->pluck('id'));

        return $agriculs;
    }
}
